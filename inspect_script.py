import docx

doc = docx.Document(r'C:\Users\hp\OneDrive\Documents\Sample documentation & certificate  format for project 2025-26.docx')

with open('inspect_doc.txt', 'w', encoding='utf-8') as out:
    for i, p in enumerate(doc.paragraphs):
        runs_info = []
        for r in p.runs:
            font_name = r.font.name
            font_size = r.font.size.pt if r.font.size else None
            runs_info.append(f"{r.text!r}({font_name},{font_size},b={r.bold})")
        out.write(f"{i:03d}: align={p.alignment} | text={p.text[:60]!r} | runs={', '.join(runs_info)}\n")

print("Inspection written to inspect_doc.txt")
