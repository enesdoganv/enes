import re, json, time, sys, csv, urllib.request, urllib.error, ssl
from concurrent.futures import ThreadPoolExecutor
from html.parser import HTMLParser
ctx=ssl.create_default_context()
UA='Mozilla/5.0 (compatible; EnesAudit/1.0)'
class P(HTMLParser):
    def __init__(s):
        super().__init__(); s.title='';s.in_title=False;s.meta={};s.links=[];s.canon='';s.hreflang=[];s.h={'h1':0,'h2':0,'h3':0};s.imgs=0;s.noalt=0;s.lang='';s.ld=[];s.in_ld=False;s.ldbuf='';s.inputs=0;s.unlabeled=0;s.labels_for=set();s.input_ids=[];s.forms=0;s.text=[];s.skip=0;s.hs=[];s.buttons_noname=0;s.aria_inputs=0;s.cur=None
    def handle_starttag(s,t,a):
        a=dict(a)
        if t=='html': s.lang=a.get('lang','')
        if t=='title': s.in_title=True
        if t=='meta':
            k=a.get('name') or a.get('property'); 
            if k: s.meta[k.lower()]=a.get('content','')
        if t=='link':
            if a.get('rel')=='canonical': s.canon=a.get('href','')
            if a.get('rel')=='alternate' and a.get('hreflang'): s.hreflang.append((a['hreflang'],a.get('href','')))
        if t=='a' and a.get('href'): s.links.append(a['href'])
        if t in s.h: s.h[t]+=1
        if t in ('h1','h2','h3','h4'): s.hs.append(int(t[1]))
        if t=='img':
            s.imgs+=1
            if 'alt' not in a: s.noalt+=1
        if t=='script' and a.get('type')=='application/ld+json': s.in_ld=True;s.ldbuf=''
        if t=='script' or t=='style': s.skip+=1
        if t=='form': s.forms+=1
        if t=='label' and a.get('for'): s.labels_for.add(a['for'])
        if t in ('input','select','textarea') and a.get('type') not in ('hidden','submit','button','image','checkbox','radio') :
            s.inputs+=1
            if not (a.get('aria-label') or a.get('aria-labelledby') or a.get('title')): s.input_ids.append(a.get('id',''))
    def handle_endtag(s,t):
        if t=='title': s.in_title=False
        if t=='script' and s.in_ld: s.in_ld=False; s.ld.append(s.ldbuf)
        if t in('script','style'): s.skip=max(0,s.skip-1)
    def handle_data(s,d):
        if s.in_title: s.title+=d
        if s.in_ld: s.ldbuf+=d
        elif not s.skip: s.text.append(d)
def fetch(row):
    kind,url=row
    r={'kind':kind,'url':url}
    t0=time.time()
    try:
        req=urllib.request.Request(url,headers={'User-Agent':UA,'Accept-Language':'fr'})
        class NoRedir(urllib.request.HTTPRedirectHandler):
            def redirect_request(s,*a,**k): return None
        op=urllib.request.build_opener(NoRedir,urllib.request.HTTPSHandler(context=ctx))
        try: resp=op.open(req,timeout=30); code=resp.status; hdr=resp.headers; body=resp.read()
        except urllib.error.HTTPError as e: code=e.code; hdr=e.headers; body=e.read() if code!=301 and code!=302 else b''
        r['ttfb_total']=round(time.time()-t0,2); r['code']=code; r['location']=hdr.get('Location','');r['size']=len(body)
        r['x_robots']=hdr.get('X-Robots-Tag',''); r['cache']=hdr.get('X-LiteSpeed-Cache','')+'|'+hdr.get('Cache-Control','')[:40]
        if body and code==200:
            h=body.decode('utf8','ignore'); p=P(); p.feed(h)
            txt=' '.join(' '.join(p.text).split())
            r.update(title=' '.join(p.title.split()),desc=p.meta.get('description',''),seo_desc_len=len(p.meta.get('description','')),robots=p.meta.get('robots',''),canon=p.canon,hreflang=json.dumps(p.hreflang),lang=p.lang,h1=p.h['h1'],h2=p.h['h2'],imgs=p.imgs,noalt=p.noalt,words=len(txt.split()),forms=p.forms,inputs=p.inputs,unlabeled=len([i for i in p.input_ids if i not in p.labels_for or not i]),og_title='og:title' in p.meta,og_image='og:image' in p.meta,twitter='twitter:card' in p.meta,viewport='viewport' in p.meta,
                jsonld=','.join(sorted(set(re.findall(r'"@type"\s*:\s*"([A-Za-z]+)"',' '.join(p.ld))))),skiplink=('skip' in h[:6000].lower()),
                heading_skip=any(b-a>1 for a,b in zip(p.hs,p.hs[1:])),links=json.dumps(sorted(set(p.links))))
    except Exception as e: r['error']=str(e)[:100]
    return r
rows=[l.split('\t') for l in open('csv/urls.tsv').read().split('\n') if l]
with ThreadPoolExecutor(8) as ex: res=list(ex.map(fetch,rows))
json.dump(res,open('csv/crawl.json','w'))
print('done',len(res))
