from docx import Document
from pathlib import Path

path = Path(__file__).with_name('reference.docx')
document = Document(path)

print('PARAGRAPHS')
for index, paragraph in enumerate(document.paragraphs):
    if paragraph.text.strip():
        print(f'{index}: [{paragraph.style.name}] {paragraph.text}')

print('\nTABLES')
for table_index, table in enumerate(document.tables):
    print(f'TABLE {table_index}: {len(table.rows)} rows x {len(table.columns)} cols')
    for row_index, row in enumerate(table.rows):
        print(f'  {row_index}: ' + ' | '.join(cell.text.replace('\n', ' / ') for cell in row.cells))

print('\nSECTIONS')
for index, section in enumerate(document.sections):
    print(index, section.page_width, section.page_height, section.top_margin, section.bottom_margin, section.left_margin, section.right_margin)
    print('header:', ' / '.join(p.text for p in section.header.paragraphs if p.text.strip()))
    print('footer:', ' / '.join(p.text for p in section.footer.paragraphs if p.text.strip()))
