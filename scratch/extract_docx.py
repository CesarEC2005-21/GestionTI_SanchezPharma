import zipfile
import xml.etree.ElementTree as ET
import os

docx_path = r"d:\xampp\htdocs\sanchez-pharma\Guía de Producto Final - Taller de Seguridad Informática(AG-C01) (1).docx"

def get_docx_text(path):
    """
    Extract text from docx file.
    """
    try:
        with zipfile.ZipFile(path) as z:
            xml_content = z.read('word/document.xml')
            tree = ET.fromstring(xml_content)
            
            # Namespaces
            ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
            
            texts = []
            for p in tree.findall('.//w:p', ns):
                para_text = ""
                for t in p.findall('.//w:t', ns):
                    if t.text:
                        para_text += t.text
                if para_text:
                    texts.append(para_text)
            
            return "\n".join(texts)
    except Exception as e:
        return str(e)

print(get_docx_text(docx_path))
