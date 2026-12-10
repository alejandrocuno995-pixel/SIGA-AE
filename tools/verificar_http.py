"""Verificación HTTP local. Ejecutar solo contra una instancia de demostración autorizada."""
import argparse
from concurrent.futures import ThreadPoolExecutor
import getpass
import http.cookiejar
import json
import os
from pathlib import Path
import re
import statistics
import time
import urllib.error
import urllib.parse
import urllib.request


def client():
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))


def request(opener, url, data=None):
    body = urllib.parse.urlencode(data).encode() if data is not None else None
    try:
        with opener.open(url, body, timeout=30) as response:
            return response.status, response.read(), dict(response.headers), response.url
    except urllib.error.HTTPError as error:
        return error.code, error.read(), dict(error.headers), error.url


def token(page):
    return re.search(r'name="_token"\s+value="([^"]+)"', page.decode()).group(1)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--base-url', default='http://127.0.0.1:8000')
    parser.add_argument('--requests', type=int, default=40)
    parser.add_argument('--output', type=Path, default=Path('verificacion-http.json'))
    args = parser.parse_args()
    if urllib.parse.urlparse(args.base_url).hostname not in ('localhost', '127.0.0.1'):
        parser.error('Esta verificación está limitada a localhost.')
    if not 1 <= args.requests <= 100:
        parser.error('Usa entre 1 y 100 solicitudes.')
    base = args.base_url.rstrip('/')
    evidence = {'base': base, 'profiles': {}, 'checks': {}}
    downloads = args.output.parent / 'descargas-verificacion'
    downloads.mkdir(parents=True, exist_ok=True)
    accounts = [('admin', '/admin'), ('ctorres', '/docente/cursos'), ('2026002', '/estudiante')]
    for username, home in accounts:
        password = os.environ.get('SIGA_QA_' + username.upper()) or getpass.getpass('Contraseña de ' + username + ': ')
        opener = client()
        _, login, _, _ = request(opener, base + '/login')
        status, page, _, url = request(opener, base + '/login', {'_token': token(login), 'login': username, 'password': password})
        assert status == 200 and url == base + home, (username, status, url)
        paths = {'admin': ['/admin/configuracion', '/admin/asistencia', '/admin/evaluaciones', '/admin/reportes'],
                 'ctorres': ['/docente/asistencia', '/docente/evaluaciones', '/docente/reportes',
                             '/docente/asistencia/sesion', '/docente/asistencia/justificacion',
                             '/docente/asistencia/consulta-individual', '/docente/asistencia/consolidado'],
                 '2026002': ['/estudiante/asistencia', '/estudiante/notas', '/estudiante/boleta']}[username]
        for path in paths:
            code, _, _, _ = request(opener, base + path)
            assert code == 200, (path, code)
        evidence['profiles'][username] = {'login': status, 'screens': len(paths)}
        if username == '2026002':
            code, pdf, headers, _ = request(opener, base + '/estudiante/boleta/pdf')
            assert code == 200 and pdf.startswith(b'%PDF-'), code
            (downloads / 'boleta-periodo.pdf').write_bytes(pdf)
            evidence['checks']['student_pdf'] = len(pdf)
            code, _, _, _ = request(opener, base + '/admin/configuracion')
            assert code == 403, code
            evidence['checks']['student_admin_forbidden'] = code
        if username == 'ctorres':
            # Derive a course identifier from the authenticated teacher's report links.
            _, report, _, _ = request(opener, base + '/docente/reportes')
            match = re.search(r'/reportes/acta/(\d+)', report.decode())
            assert match, 'No hay un curso de demostración con acta.'
            course_id = match.group(1)
            for extension, path in [('pdf', '/reportes/acta/' + course_id + '/pdf'),
                                    ('xlsx', '/reportes/asistencia/' + course_id + '/exportar/excel'),
                                    ('csv', '/reportes/asistencia/' + course_id + '/exportar/csv')]:
                code, content, _, _ = request(opener, base + path)
                assert code == 200, (extension, code)
                if extension == 'pdf': assert content.startswith(b'%PDF-')
                if extension == 'xlsx': assert content.startswith(b'PK')
                if extension == 'csv': assert b'FI' in content and b'FJ' in content
                (downloads / ('reporte.' + extension)).write_bytes(content)
                evidence['checks'][extension] = len(content)
            code, _, _, _ = request(opener, base + '/logout', {'_token': 'invalid-token'})
            assert code == 419, code
            evidence['checks']['csrf_missing_or_invalid'] = code
            def read_page(index):
                start = time.perf_counter()
                status, _, _, _ = request(opener, base + paths[index % len(paths)])
                return status, time.perf_counter() - start
            start = time.perf_counter()
            with ThreadPoolExecutor(max_workers=4) as pool:
                results = list(pool.map(read_page, range(args.requests)))
            assert all(code == 200 for code, _ in results), results
            ordered = sorted(seconds for _, seconds in results)
            evidence['load'] = {'requests': len(results), 'concurrency': 4, 'errors': 0,
                'elapsed_seconds': round(time.perf_counter() - start, 3),
                'median_seconds': round(statistics.median(ordered), 3),
                'p95_seconds': round(ordered[max(0, int(len(ordered) * .95) - 1)], 3),
                'scope': 'Carga local limitada; servidor PHP de desarrollo. No acredita capacidad de producción.'}
    # SQL-looking input is rejected as a credential, without opening an authenticated session.
    opener = client()
    _, page, _, _ = request(opener, base + '/login')
    code, _, _, url = request(opener, base + '/login', {'_token': token(page), 'login': "admin' OR 1=1 --", 'password': 'invalid'})
    assert code == 200 and url == base + '/login', (code, url)
    evidence['checks']['invalid_login_rejected'] = True
    args.output.write_text(json.dumps(evidence, ensure_ascii=False, indent=2), encoding='utf-8')
    print(json.dumps(evidence, ensure_ascii=False, indent=2))


if __name__ == '__main__':
    main()
