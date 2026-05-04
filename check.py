import os
import re
from urllib.parse import urlparse, unquote

def check_html(filepath, files_dir):
    missing = []
    with open(filepath, 'r', encoding='utf-8', errors='ignore') as f:
        content = f.read()
        
    links = re.findall(r'(?:src|href)=[\'\"]([^\'\"]+)[\'\"]', content, re.IGNORECASE)
    
    for link in links:
        link = unquote(link)
        if link.startswith('data:') or link.startswith('#') or link.startswith('mailto:') or link.startswith('tel:'):
            continue
        if link.startswith('http://') or link.startswith('https://'):
            pass 
        else:
            link = link.split('?')[0].split('#')[0]
            if not link: continue
            
            base_dir = os.path.dirname(filepath)
            target = os.path.join(base_dir, link)
            
            if not os.path.exists(target):
                missing.append(link)
                
    return missing

for page in ['home', 'about', 'contact']:
    html_file = f'{page}/Elimani Agro Trading Co. Limited.htm'
    files_dir = f'{page}/Elimani Agro Trading Co. Limited_files'
    missing = check_html(html_file, files_dir)
    print(f'Missing in {page}: {set(missing)}')
