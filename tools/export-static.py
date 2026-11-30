"""
Exporteert de vijf pagina's van een draaiende WordPress-site met het Zuidelijke Regatta-thema
naar een statische site (map site/). Gebruik: python3 tools/export-static.py site http://localhost:8080
"""
import re, os, sys, urllib.request, urllib.parse, posixpath
BASE=sys.argv[2] if len(sys.argv)>2 else 'http://localhost:8080'; OUT=sys.argv[1]
PAGES=['/','/wedstrijd/','/deelnemers/','/bezoekers/','/locatie/']
done={}
def local_path(u):
    p=urllib.parse.urlparse(u)
    path=p.path
    if path.endswith('/'): path+='index.html'
    return path.lstrip('/')
def fetch(u):
    with urllib.request.urlopen(u) as r: return r.read()
def rel(frm, to):
    r=posixpath.relpath(to, posixpath.dirname(frm) or '.')
    return r
URLRE=re.compile(r'(?:https?:)?//localhost:8080(/[^"\'\s)<>,\\]*)|(?:https?:\\/\\/localhost:8080)(\\/[^"\'\s<>]*)')
def handle_asset(u, frm):
    path=local_path(u)
    if u not in done:
        try: data=fetch(u)
        except Exception as e: print('fail',u,e); done[u]=None; return None
        done[u]=path
        if path.endswith('.css'):
            txt=data.decode('utf-8','ignore')
            def css_sub(m):
                inner=m.group(1).strip('\'"')
                if inner.startswith('data:') or inner.startswith('#'): return m.group(0)
                absu=urllib.parse.urljoin(u, inner)
                if 'localhost:8080' not in absu: return m.group(0)
                lp=handle_asset(absu.split('#')[0], path)
                return 'url(%s)'%rel(path, lp) if lp else m.group(0)
            txt=re.sub(r'url\(([^)]+)\)', css_sub, txt)
            data=txt.encode()
        full=os.path.join(OUT,path); os.makedirs(os.path.dirname(full),exist_ok=True)
        open(full,'wb').write(data)
    return done[u]
SKIP=re.compile(r'(wp-json|xmlrpc|/feed/|wp-emoji|/comments/|oembed|wp-login|wp-admin)')
for pg in PAGES:
    html=fetch(BASE+pg).decode('utf-8')
    me=local_path(BASE+pg)
    # strip emoji + head junk
    html=re.sub(r'<script[^>]*>[^<]*wp-emoji[\s\S]*?</script>','',html)
    html=re.sub(r'<link[^>]+(EditURI|alternate|https://api\.w\.org/|shortlink)[^>]*>\n?','',html)
    html=re.sub(r'\s(srcset|sizes)="[^"]*"','',html)
    html=re.sub(r'<meta name="generator"[^>]*>\n?','',html)
    def sub(m):
        u=m.group(0)
        clean=u.replace('\\/','/')
        if clean.startswith('//'): clean='http:'+clean
        path_q=clean.split('#')
        target=path_q[0]
        if SKIP.search(target): return u
        p=urllib.parse.urlparse(target)
        if p.path.rstrip('/') in ('','/wedstrijd','/deelnemers','/bezoekers','/locatie') and not p.query:
            lp=local_path(BASE+(p.path if p.path.endswith('/') else p.path+'/'))
        else:
            lp=handle_asset(target, me)
            if not lp: return u
        r=rel(me, lp)
        if len(path_q)>1: r+='#'+path_q[1]
        return r.replace('/','\\/') if '\\/' in u else r
    html=re.sub(r'(?:https?:)?(?:\\/\\/|//)localhost:8080(?:\\/|/)[^"\'\s)<>,]*|https?://localhost:8080(?=["\'])', sub, html)
    # import map: relatieve paden moeten met ./ of ../ beginnen
    def fixmap(m):
        return m.group(1)+re.sub(r'(":")(?!\.|/|http)', r'\1./', m.group(2))+m.group(3)
    html=re.sub(r'(<script[^>]*importmap[^>]*>)([\s\S]*?)(</script>)',fixmap,html)
    # instellingen.js + settings.js als eerste laden
    up='../'*me.count('/')
    inject='<script src="%sinstellingen.js"></script>\n<script defer src="%ssettings.js"></script>\n'%(up,up)
    html=html.replace('<head>','<head>\n'+inject,1)
    full=os.path.join(OUT,me); os.makedirs(os.path.dirname(full) or OUT,exist_ok=True)
    open(full,'w').write(html)
print(len([v for v in done.values() if v]),'assets')
