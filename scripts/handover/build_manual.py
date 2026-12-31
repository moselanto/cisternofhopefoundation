
import copy, re, os
from docx import Document
from docx.shared import Pt, Cm, RGBColor
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
from docx.enum.text import WD_BREAK
SRC='/home/user/template/Revised Quotation.docx'
OUT='/home/user/out/COHF_Website_Handover_Manual_v1.2.docx'
REF='PMF-HO-2026-0112'
PURPLE='4900FF'; ORANGE='FF4C29'; DARK='1F1F2E'; GREY='5F6370'; TEAL='468C98'; LAV='D9D3F5'; LIGHT='F1ECFF'; PALE='F8F7FC'; WARN='FFF1EC'
d=Document(SRC)
body=d.element.body
for el in list(body):
    if el.tag!=qn('w:sectPr'): body.remove(el)
for t in d.sections[0].header._element.iter(qn('w:t')):
    if t.text=='WEB SOLUTIONS QUOTATION': t.text='WEBSITE HANDOVER MANUAL'
    elif t.text and t.text.startswith('Ref:'): t.text='Ref: '+REF
def rpr(run,bold=False,italic=False,color=None,size=None):
    run.bold=bold; run.italic=italic
    if color: run.font.color.rgb=RGBColor.from_string(color)
    if size: run.font.size=Pt(size)
    return run
def spacing(p,before=0,after=120,keep=False):
    pf=p.paragraph_format; pf.space_before=Pt(before/20); pf.space_after=Pt(after/20)
    if keep: pf.keep_with_next=True
def bottom_border(p,color,sz=6,space=4):
    pPr=p._p.get_or_add_pPr(); b=OxmlElement('w:pBdr'); e=OxmlElement('w:bottom')
    e.set(qn('w:val'),'single'); e.set(qn('w:sz'),str(sz)); e.set(qn('w:space'),str(space)); e.set(qn('w:color'),color)
    b.append(e); pPr.append(b)
def rich(p,text,base_color=None,size=None):
    for part in re.split(r'(\*\*[^*]+\*\*)',text):
        if not part: continue
        if part.startswith('**'): rpr(p.add_run(part[2:-2]),bold=True,color=DARK,size=size)
        else: rpr(p.add_run(part),color=base_color,size=size)
def para(text,after=120,color=None,size=None):
    p=d.add_paragraph(); spacing(p,0,after); rich(p,text,color,size); return p
sec_no=[0]
def pagebreak():
    p=d.add_paragraph(); p.add_run().add_break(WD_BREAK.PAGE); spacing(p,0,0)
def h1(title,newpage=True):
    sec_no[0]+=1
    p=d.add_paragraph(style='Heading 1'); spacing(p,0,120,True); bottom_border(p,LAV,6,4)
    if newpage: p.paragraph_format.page_break_before=True
    rpr(p.add_run(f'{sec_no[0]:02d}  {title.upper()}'),bold=True,color=ORANGE,size=14)
def h2(title):
    p=d.add_paragraph(style='Heading 2'); spacing(p,200,60,True)
    rpr(p.add_run(title),bold=True,color=DARK,size=11.5)
def bullets(items):
    for it in items:
        p=d.add_paragraph(style='List Bullet'); spacing(p,0,40); rich(p,it)
def steps(items):
    for i,it in enumerate(items,1):
        p=d.add_paragraph(); spacing(p,0,50)
        pf=p.paragraph_format; pf.left_indent=Cm(0.9); pf.first_line_indent=Cm(-0.9)
        pPr=p._p.get_or_add_pPr(); tabs=OxmlElement('w:tabs'); tab=OxmlElement('w:tab'); tab.set(qn('w:val'),'left'); tab.set(qn('w:pos'),'510'); tabs.append(tab); pPr.append(tabs)
        rpr(p.add_run(f'{i}.\t'),bold=True,color=PURPLE); rich(p,it)
def set_cell_bg(cell,fill):
    tcPr=cell._tc.get_or_add_tcPr(); shd=OxmlElement('w:shd'); shd.set(qn('w:val'),'clear'); shd.set(qn('w:color'),'auto'); shd.set(qn('w:fill'),fill); tcPr.append(shd)
def tbl_borders(t,color=LAV,none=False):
    tblPr=t._tbl.tblPr; b=OxmlElement('w:tblBorders')
    for side in ['top','left','bottom','right','insideH','insideV']:
        e=OxmlElement(f'w:{side}')
        if none: e.set(qn('w:val'),'nil')
        else: e.set(qn('w:val'),'single'); e.set(qn('w:sz'),'4'); e.set(qn('w:color'),color)
        b.append(e)
    tblPr.append(b)
    m=OxmlElement('w:tblCellMar')
    for side,w in [('top',80),('left',110),('bottom',80),('right',110)]:
        e=OxmlElement(f'w:{side}'); e.set(qn('w:w'),str(w)); e.set(qn('w:type'),'dxa'); m.append(e)
    tblPr.append(m)
def set_widths(t,widths):
    for row in t.rows:
        for c,w in zip(row.cells,widths): c.width=Cm(w)
def cell_text(cell,text,bold=False,color=GREY,size=9,white=False):
    cell.text=''
    for i,line in enumerate(text.split('\n')):
        p=cell.paragraphs[0] if i==0 else cell.add_paragraph(); spacing(p,0,20)
        if white: rpr(p.add_run(line),bold=True,color='FFFFFF',size=size)
        elif bold: rpr(p.add_run(line.replace('**','')),bold=True,color=DARK,size=size)
        else: rich(p,line,color,size)
def table(headers,rows,widths,first_bold=True):
    t=d.add_table(rows=1+len(rows),cols=len(headers)); tbl_borders(t)
    for i,h in enumerate(headers):
        c=t.rows[0].cells[i]; set_cell_bg(c,PURPLE); cell_text(c,h,white=True,size=9.5)
    trPr=t.rows[0]._tr.get_or_add_trPr(); th=OxmlElement('w:tblHeader'); th.set(qn('w:val'),'true'); trPr.append(th)
    for r,row in enumerate(rows,1):
        trPr=t.rows[r]._tr.get_or_add_trPr(); cs=OxmlElement('w:cantSplit'); cs.set(qn('w:val'),'true'); trPr.append(cs)
        for i,val in enumerate(row):
            c=t.rows[r].cells[i]; cell_text(c,val,bold=(first_bold and i==0),size=9)
            if r%2==0: set_cell_bg(c,PALE)
    set_widths(t,widths); sp=d.add_paragraph(); spacing(sp,0,80)
def callout(kind,text):
    fill,col,label={'tip':(LIGHT,PURPLE,'TIP'),'important':(WARN,ORANGE,'IMPORTANT'),'note':('EEF6F7',TEAL,'NOTE')}[kind]
    t=d.add_table(rows=1,cols=1); tbl_borders(t,none=True)
    c=t.rows[0].cells[0]; set_cell_bg(c,fill)
    tcPr=c._tc.get_or_add_tcPr(); b=OxmlElement('w:tcBorders'); l=OxmlElement('w:left'); l.set(qn('w:val'),'single'); l.set(qn('w:sz'),'24'); l.set(qn('w:color'),col); b.append(l); tcPr.append(b)
    c.text=''; p=c.paragraphs[0]; spacing(p,0,20); rpr(p.add_run(label+':  '),bold=True,color=col,size=9); rich(p,text,DARK,9)
    set_widths(t,[17]); sp=d.add_paragraph(); spacing(sp,0,60)
def stat_cards(vals,labels):
    t=d.add_table(rows=2,cols=len(vals)); tbl_borders(t,none=True)
    for i,(v,l) in enumerate(zip(vals,labels)):
        for r in (0,1): set_cell_bg(t.rows[r].cells[i],LIGHT)
        c=t.rows[0].cells[i]; c.text=''; p=c.paragraphs[0]; p.alignment=1; spacing(p,0,10); rpr(p.add_run(v),bold=True,color=PURPLE,size=13)
        c=t.rows[1].cells[i]; c.text=''; p=c.paragraphs[0]; p.alignment=1; spacing(p,0,10); rpr(p.add_run(l),color=GREY,size=8.5)
    set_widths(t,[17/len(vals)]*len(vals)); sp=d.add_paragraph(); spacing(sp,0,80)
def image(path,width_cm=15,caption=None):
    p=d.add_paragraph(); p.alignment=1; spacing(p,60,40); p.add_run().add_picture(path,width=Cm(width_cm))
    if caption:
        c=d.add_paragraph(); c.alignment=1; spacing(c,0,140); rpr(c.add_run(caption),italic=True,color=GREY,size=8.5)

# ================= COVER =================
p=d.add_paragraph(); spacing(p,600,0)
p=d.add_paragraph(); spacing(p,0,40); rpr(p.add_run('HANDOVER DOCUMENT'),bold=True,color=ORANGE,size=11)
p=d.add_paragraph(); spacing(p,0,40); rpr(p.add_run('Website Handover & Editing Manual'),bold=True,color=PURPLE,size=28)
p=d.add_paragraph(); spacing(p,0,120); rpr(p.add_run('Cistern of Hope Foundation'),bold=True,color=DARK,size=22)
p=d.add_paragraph(); spacing(p,0,480); bottom_border(p,ORANGE,18,4)
rpr(p.add_run('cisternofhopefoundation.org: a step-by-step guide to editing every page, the Hope Market shop, online giving, plugins and the day-to-day care of the website'),italic=True,color=GREY,size=12)
t=d.add_table(rows=1,cols=2); tbl_borders(t,none=True)
for i,(lab,name,lines,fill) in enumerate([
    ('PREPARED FOR','Cistern of Hope Foundation',['Website Administrator / Communications','info@cisternofhopefoundation.org','+254 182 751 610'],LIGHT),
    ('PREPARED BY','Moses Munyi',['Pimofy Digital LLP','moses@pimofydigital.com','+254 703 201 241'],PALE)]):
    c=t.rows[0].cells[i]; set_cell_bg(c,fill); c.text=''
    p=c.paragraphs[0]; spacing(p,0,20); rpr(p.add_run(lab),bold=True,color=ORANGE,size=9)
    p=c.add_paragraph(); spacing(p,0,20); rpr(p.add_run(name),bold=True,color=DARK,size=14)
    for l in lines:
        p=c.add_paragraph(); spacing(p,0,20); rpr(p.add_run(l),color=GREY,size=10)
set_widths(t,[8.5,8.5]); sp=d.add_paragraph(); spacing(sp,0,240)
t=d.add_table(rows=2,cols=4); tbl_borders(t)
for i,(h,v) in enumerate([('Document Ref.',REF),('Date of Issue','22 December 2026'),('Version','1.2'),('Theme Release','15.0.1')]):
    c=t.rows[0].cells[i]; set_cell_bg(c,PURPLE); cell_text(c,h,white=True,size=9)
    cell_text(t.rows[1].cells[i],v,bold=True,size=10)
set_widths(t,[4.25]*4); sp=d.add_paragraph(); spacing(sp,0,600)
p=d.add_paragraph(); spacing(p,0,40); rpr(p.add_run('CONFIDENTIAL'),bold=True,color=TEAL,size=8)
p=d.add_paragraph(); spacing(p,0,80); rpr(p.add_run('This manual is prepared for the staff of Cistern of Hope Foundation. It refers to administrator accounts and payment settings. Keep it within the Foundation and never write passwords, keys or codes inside it.'),color=GREY,size=8.5)

# ================= CONTENTS =================
p=d.add_paragraph(); spacing(p,0,120); bottom_border(p,LAV,6,4); p.paragraph_format.page_break_before=True; rpr(p.add_run('CONTENTS'),bold=True,color=ORANGE,size=14)
contents=[('01','Welcome & How to Use This Manual','Who this is for, the golden rules'),
 ('02','The Website at a Glance','Key facts and what powers the site'),
 ('03','Logging In & Keeping Accounts Safe','Signing in, two-step verification, users'),
 ('04','Finding Your Way Around the Dashboard','What every item in the left-hand menu does'),
 ('05','Quick Guides: Everyday Updates','Partners, footer, news, events, donations, stories, videos'),
 ('06','Basic Editing Skills','Text, headings, images, links, buttons, saving, undo'),
 ('07','Editing in Elementor','Pages, header and footer: widgets, Texts and Photos'),
 ('08','Page-by-Page Editing Guide','Every page on the website and where to edit it'),
 ('09','Site-Wide Settings','Contact details, site text, logo, menus, WhatsApp'),
 ('10','Programmes, Stories, News & Other Content','Step by step for each type of content'),
 ('11','Photos, Videos & the Gallery','Preparing, uploading and describing images'),
 ('12','Impact Figures','The numbers on the homepage and Impact page'),
 ('13','The Hope Market Shop','Products, services, categories and orders'),
 ('14','Online Giving with Paystack','Giving settings, donation records, going live'),
 ('15','Contact Forms & Enquiries','Where messages go and spam protection'),
 ('16','Search Engines (SEO) with Rank Math','Page titles, descriptions and good habits'),
 ('17','Plugins','What is installed, why, and how to update safely'),
 ('18','Routine Care & Maintenance','Daily to yearly checklist, backups, renewals'),
 ('19','Troubleshooting & FAQs','Quick fixes for common problems'),
 ('20','Do Not Touch: Protected Areas','Settings that can break the website'),
 ('21','Technical Reference','For a future developer or IT support'),
 ('22','Support, Contacts & Handover Sign-Off','Who to call and the handover checklist')]
t=d.add_table(rows=len(contents),cols=3); tbl_borders(t)
for r,(n,ti,de) in enumerate(contents):
    c=t.rows[r].cells[0]; set_cell_bg(c,LIGHT); c.text=''; p=c.paragraphs[0]; p.alignment=1; spacing(p,0,10); rpr(p.add_run(n),bold=True,color=PURPLE,size=10)
    cell_text(t.rows[r].cells[1],ti,bold=True,size=9.5); cell_text(t.rows[r].cells[2],de,size=9)
set_widths(t,[1.4,7.6,8])

# ================= 01 =================
h1('Welcome & How to Use This Manual')
para('Dear Cistern of Hope Foundation team,')
para('Thank you for the trust you have placed in Pimofy Digital to design, build and care for your website. This manual hands the day-to-day running of **cisternofhopefoundation.org** over to you. It is written for someone who is **not an IT person**: every task is explained in plain language, step by step, in the order you will see it on your screen.')
para('The website has been built so that the Foundation can update almost everything itself, without a developer and without touching any code. Wording, photographs, programmes, stories, reports, team profiles, partners, shop products and giving settings are all edited from the WordPress dashboard.')
h2('How this manual is organised')
bullets(['**Sections 01 to 04** give you the basics: what the website is made of, how to log in safely and how to find your way around the dashboard.',
 '**Section 05, Quick Guides**, is the place to start for everyday updates: partners, the footer, news, events, donations, impact stories and video stories, each in a few simple steps.',
 '**Sections 06 to 16** explain editing in detail: blocks, Elementor, every page and every type of content, telling you exactly where to click.',
 '**Sections 17 to 20** cover plugins, maintenance, troubleshooting and the few areas you should never change.',
 '**Sections 21 and 22** are a technical reference for a future developer, support contacts and the handover sign-off.'])
h2('How to read the instructions')
table(['When you see','It means'],[
 ['**Pages → All Pages**','Click **Pages** in the black menu on the left of the dashboard, then click **All Pages** underneath it.'],
 ['**Update** / **Publish**','The blue button at the top right of the editing screen.'],
 ['TIP box','A helpful shortcut or good habit.'],
 ['IMPORTANT box','Something that protects the Foundation, its donors or the people it serves. Please always follow it.']],[4.5,12.5])
h2('The five golden rules')
steps(['**Publish only facts the Foundation can prove.** Figures, dates, names and partners must come from the Foundation\'s own records. Never estimate or round up.',
 '**Protect the people you serve.** A story or photograph of a child or vulnerable adult is published only when written, informed consent is held.',
 '**Preview before you publish.** Use the Preview button to check your change on a phone-sized screen and on a computer.',
 '**Never share passwords or payment keys** by email, WhatsApp or in any document, including this one.',
 '**When in doubt, save as a draft and ask.** A draft is never seen by the public, and nothing is lost.'])
callout('tip','The dashboard has its own short guide: go to **Foundation → Site guide**. It shows the same "where things live" map as this manual, so you always have it at hand.')

# ================= 02 =================
h1('The Website at a Glance')
stat_cards(['22','12','149+','2'],['Public pages incl. shop & legal','Programme areas','Hope Market items & services','Ways to support: Give & Shop'])
image('/home/user/shots/home-desktop.jpg',15.5,'Figure 1: The homepage of cisternofhopefoundation.org on a desktop computer')
h2('Key facts')
table(['Item','Details'],[
 ['Website address','https://cisternofhopefoundation.org'],
 ['Staff login address','https://cisternofhopefoundation.org/wp-admin (opens the branded staff login page)'],
 ['Website software','WordPress, the world\'s most widely used website system (version 6.2 or newer, PHP 8.0 or newer)'],
 ['Design (theme)','"Cistern of Hope Foundation" custom theme, release 15.0.1, built by Pimofy Digital on a lightweight base theme called "COHF Base". Pages, header and footer are editable in Elementor (free version); no paid plugins are needed.'],
 ['Online shop','The Hope Market, powered by WooCommerce'],
 ['Online giving','Support Our Work page, powered by Paystack (card and mobile money), kept completely separate from the shop'],
 ['Search engines','Rank Math SEO plugin plus the theme\'s own search-engine settings'],
 ['Web server','LiteSpeed web server at the hosting provider'],
 ['Look and feel','Hope Green, Sunlight Gold and warm Ivory, with the Inter and Playfair Display fonts; designed to WCAG 2.1 AA accessibility'],
 ['Code and records','GitHub repository github.com/moselanto/cisternofhopefoundation, maintained by Pimofy Digital'],
 ['Foundation contacts','Office: Kabete, behind N Market, Nairobi. P.O. Box 23524-00625, Nairobi. Phone/WhatsApp +254 182 751 610. info@cisternofhopefoundation.org']],[4.2,12.8])
h2('How the website is put together')
para('Think of the website as three layers. You only ever work in the first two:')
table(['Layer','What it is','Who edits it'],[
 ['1. Content','The words, photos, programmes, stories, reports, products and team profiles.','You, in the dashboard'],
 ['2. Settings','Contact details, site-wide wording, menus, impact figures, giving settings and SEO.','You, in the dashboard'],
 ['3. Design & code','The theme files that control layout, colours, security and how payments work.','A developer only (Pimofy Digital)']],[3.2,9,4.8])
callout('note','Many pages are filled automatically from "content types". For example, the Programmes page lists everything you have added under **Programmes**, and the Impact Stories page lists everything under **Impact Stories**. To change what appears there, edit the item itself, not the page.')

# ================= 03 =================
h1('Logging In & Keeping Accounts Safe')
h2('Logging in')
steps(['Open your web browser (Chrome, Edge, Safari or Firefox) and go to **cisternofhopefoundation.org/wp-admin**.',
 'The branded staff login page opens. Type your **username or email address** and your **password**.',
 'Tick **Remember Me** only on your own private computer. On a shared computer leave it unticked.',
 'Click **Log In**. If two-step verification is on for your account, open your authenticator app and type the **6-digit code** shown.',
 'You now see the **Dashboard**. To leave, hover over your name at the top right and click **Log Out**.'])
callout('tip','Forgot your password? On the login page click **Lost your password?**, enter your email and follow the link that arrives in your inbox. The link works once and expires quickly.')
h2('Password rules')
bullets(['At least **12 characters**, not only numbers, and not containing your name or email address.',
 'Use a different password from your email, banking or social media.',
 'Store it in a password manager (for example Google Password Manager, Bitwarden or 1Password), not on paper or in WhatsApp.',
 'For your security you are signed out automatically after 8 hours (7 days if you ticked Remember Me).'])
h2('Setting up two-step verification (required for all staff)')
para('Two-step verification means that even if someone learns your password, they still cannot log in without your phone. Every staff account has 7 days after its first login to set it up; after that the rest of the dashboard stays locked until it is done.')
steps(['Install a free authenticator app on your phone: **Google Authenticator**, **Microsoft Authenticator**, **Authy** or **1Password**.',
 'In the dashboard click the **Set it up now** button, or go to **Users → Profile** and scroll to **Two-Factor Options**.',
 'Tick **Authenticator App**. A QR code appears. In the app tap **+** or **Add account** and scan the QR code.',
 'Type the 6-digit code from the app into the box to confirm.',
 'Tick **Recovery Codes** and click **Generate**. Print or write down the codes and keep them somewhere safe and private. They let you in if you lose your phone.',
 'Set the primary method to **Authenticator App** and click **Update Profile** at the bottom of the page.'])
callout('important','Two-step verification uses the free **Two Factor** plugin. If it is not yet installed, the dashboard shows an **Install Two Factor** button that only an Administrator can click. Never switch two-step verification off to "make things easier".')
h2('User roles: who can do what')
table(['Role','Can do','Give it to'],[
 ['Administrator','Everything, including plugins, users, payment and site settings.','One or two trusted senior people only'],
 ['Editor','Create, edit and publish all pages, programmes, stories, news and media. Cannot change plugins, users or payments.','Staff who update the website'],
 ['Author','Write and publish their own news posts and upload images.','Occasional contributors'],
 ['Contributor','Write drafts that an Editor reviews and publishes.','Volunteers and interns'],
 ['Shop Manager','Manage Hope Market products and orders without access to site settings.','The person who handles shop orders']],[3.2,9.3,4.5])
h2('Adding a new staff user')
steps(['Go to **Users → Add New User**.',
 'Enter a **username** (for example jane.wanjiku), their **work email**, and first and last name.',
 'Keep the suggested strong password, and keep **Send the new user an email** ticked so they set their own password.',
 'Choose the **Role** from the table above. When unsure, choose **Editor**, not Administrator.',
 'Click **Add New User**. Ask the person to log in and set up two-step verification the same day.'])
h2('When someone leaves the Foundation')
steps(['Go to **Users → All Users**, hover over their name and click **Delete**.',
 'When asked, choose **Attribute all content to** another staff member, so their pages and stories stay on the website.',
 'Click **Confirm Deletion**. If they knew any shared password (hosting, email, Paystack), change it the same day.'])

# ================= 04 =================
h1('Finding Your Way Around the Dashboard')
para('After logging in you see the **Dashboard**. The black menu on the left is how you reach everything. Hover over an item to see its sub-menu. The table explains each item.')
table(['Menu item','What you manage there'],[
 ['Dashboard','Welcome screen, notices and reminders (for example plugin updates or missing photo descriptions).'],
 ['Foundation','The Foundation\'s control centre: **Site guide**, **Organisation details** (phone, email, address, social links), **Site Text** (theme wording) and **Giving** (Paystack settings and donation records).'],
 ['Posts','General blog posts (rarely used; announcements go under News).'],
 ['Media','The Media Library: every photo, PDF and file uploaded to the website.'],
 ['Pages','The main pages: About, Impact, Contact, Support Our Work, the legal pages and others.'],
 ['Programmes','The twelve programme areas, each with its purpose, activities and reported indicators.'],
 ['Impact Stories','Human stories from the field. A story cannot be published until consent is confirmed.'],
 ['Video Stories','Video stories from the Foundation\'s work.'],
 ['News','Announcements and updates.'],
 ['Events','Community programmes, forums and outreach activities.'],
 ['Reports','Annual reports, programme reports and strategic documents (PDF).'],
 ['Resources','Policies, publications and downloadable documents.'],
 ['Leadership','Profiles of the executive leadership, board and management team.'],
 ['Partners','Confirmed partners only. A partner stays hidden until the partnership is confirmed in writing.'],
 ['Gallery photos','Photographs shown on the Gallery page, grouped in categories.'],
 ['WooCommerce','Hope Market orders, customers, payments, shipping and shop settings.'],
 ['Products','Hope Market items and bookable services, with prices, photos and categories.'],
 ['Rank Math SEO','Search-engine settings (titles, descriptions, sitemap).'],
 ['Appearance','**Customise** (logo, photos, impact figures) and **Menus** (top and footer menus). Do not change the theme here.'],
 ['Plugins','Add-ons that extend WordPress. Administrators only (Section 17).'],
 ['Users','Staff accounts and your own profile (password and two-step verification).'],
 ['Tools / Settings','Technical settings. Leave unchanged unless Pimofy Digital advises otherwise.']],[3.6,13.4])
callout('tip','The thin black bar along the top of the screen is the **admin bar**. Click the Foundation name on its left to open the public website, and **Edit Page** to jump straight into the editor of the page you are viewing.')

# ================= QUICK GUIDES =================
h1('Quick Guides: Everyday Updates')
para('This chapter is the **short version** of the manual for the updates staff make most often. Each guide tells you **where to go, what to click and what to type**, with a real example for every box. Follow the numbered steps in order. If you are unsure, click **Save draft** instead of **Publish** and ask Pimofy Digital to check it.')
h2('Where do I change it?')
table(['I want to…','Go to (left-hand menu)','Guide'],[
 ['Add, change or remove a **partner**','**Partners → Add New** or **Partners → All Partners**','A'],
 ['Change the **footer** (contacts, social icons, headings, buttons)','**Foundation → Organisation details**, or the **Site footer** template in Elementor','B'],
 ['Post **news**','**News → Add New**','C'],
 ['Add or update an **event**','**Events → Add New**','D'],
 ['Change **donation** amounts, wording, or see who gave','**Foundation → Giving**, **Foundation → Donations**, Paystack','E'],
 ['Publish an **impact story**','**Impact Stories → Add New**','F'],
 ['Add a **video story**','**Video Stories → Add New**','G']],[6.5,8.3,2.2])
h2('Every update follows the same four steps')
table(['Step','What you do'],[
 ['1. Open','Click the item in the **left-hand menu**, then **Add New** (new) or click its name (change).'],
 ['2. Fill in','Type the **title** and the **text**, add a **photo** (Set featured image, on the right), then scroll down and fill in the **boxes below the text**.'],
 ['3. Check','Click **Preview** (top right). Use the phone icon to check how it looks on a mobile.'],
 ['4. Publish','Click **Publish** (new) or **Update** (change). Then open the page on the website to confirm.']],[3,14])
callout('tip','The **Excerpt** box (right-hand panel, **Post** tab) holds the one- or two-sentence summary shown on cards and listings. Always fill it in: it makes listings look tidy and helps Google.')

h2('A. Partners')
para('**Where partners appear:** the **Partners** page and the partner logos on the homepage.')
steps(['Go to **Partners → Add New**. To change an existing partner, go to **Partners → All Partners** and click the name.',
 'Type the partner\'s name in **Add title**, for example **Deliverance Church Kabete N**.',
 'In the large text area write **2 to 4 short paragraphs** about the partnership: how it started, what you do together and a thank-you.',
 'On the right, click **Set featured image** and upload the partner\'s **logo** (PNG, about 600 px wide, transparent background if possible).',
 'Scroll down to **Partner details** and fill in the boxes in the table below.',
 'Tick **Partnership confirmed in writing**, then click **Publish**.'])
table(['Box','What to type','Example'],[
 ['Partnership confirmed in writing','Tick only when the partner has agreed **in writing** to be named. Without the tick the partner stays hidden.','✔'],
 ['Current or past partner','Choose one. It decides which list the partner appears in.','Current partner'],
 ['Headline','One short line about the partnership.','Our First Believer in Hope'],
 ['Partner type','The kind of organisation.','Faith-based organisation'],
 ['Partnership period','When the partnership ran. Leave empty if unsure.','Since 2021'],
 ['What we accomplished together','One achievement per line.','Free meeting venues for our activities'],
 ['Headline figure + What the figure counts','One real, recorded number (optional).','297 + children reached through our community efforts'],
 ['Related programme','Choose the programme it supports (optional).','Child Welfare & Education'],
 ['Website','The partner\'s full web address (optional).','https://www.example.org']],[4.6,7.6,4.8])
bullets(['**Change the order:** on the right, under **Order** (Page attributes), a smaller number shows first (1, 2, 3…).',
 '**Partnership ended:** change **Current or past partner** to **Past partner** and click **Update**. Do not delete it; the history stays.',
 '**Remove completely:** **Partners → All Partners**, hover over the name and click **Trash**.'])

h2('B. The footer (bottom of every page)')
para('The footer appears on **every page**, so one change updates the whole website. Each part of the footer is changed in one place:')
table(['Footer part','Where to change it'],[
 ['Logo','**Appearance → Customise → Site Identity**'],
 ['Foundation name and motto beside the logo','**Foundation → Organisation details → Identity**'],
 ['Short description under the logo','**Foundation → Organisation details → Identity** (short description)'],
 ['Phone, WhatsApp, email and postal address','**Foundation → Organisation details → Contact**'],
 ['Social media icons (Facebook, Instagram, YouTube…)','**Foundation → Organisation details → Social media**. Paste the full address starting with https:// ; leave a box empty to hide that icon.'],
 ['Headings (**Explore**, **Get involved**, **Contact**), button words (**Support Our Work**, **Partner With Us**) and link labels','Elementor: the **Site footer** template (steps below)'],
 ['Copyright line and legal links (Privacy, Terms, Refunds…)','Automatic. The year updates itself; the legal pages are edited under **Pages**.']],[7,10])
para('**To change the footer wording in Elementor:**')
steps(['Go to **Templates → Saved Templates** (or **Foundation → Elementor**, section **Header and footer**).',
 'Hover over **Site footer (Cistern of Hope)** and click **Edit with Elementor**.',
 'Click the footer in the preview. In the left panel open **Texts**.',
 'Change the wording in the boxes. The preview updates as you type. Leave a box empty to go back to the standard wording.',
 'Click **Update**, then check the footer on any page of the website.'])
callout('note','The header (logo, menu and **Support Our Work** button) is changed the same way, using the **Site header (Cistern of Hope)** template. Menu links are managed in **Appearance → Menus**.')

h2('C. News')
para('**Where news appears:** the **News** page (cisternofhopefoundation.org/news/) and the latest-news lists on the website.')
steps(['Go to **News → Add New**.',
 'Type a short, clear **title**, for example **Back-to-school packs delivered to 40 pupils in Uthiru**.',
 'Write the story: **what happened, where, when, who benefited**, and thank anyone who helped. Short paragraphs of 2 to 3 sentences read best on phones.',
 'Click **Set featured image** and upload a landscape photo (1200 x 800 px) with consent for anyone shown.',
 'On the right, fill in the **Excerpt** (one or two sentences). Optionally choose **Programme area**, **Location** and **Year**.',
 'Click **Preview**, then **Publish**.'])
bullets(['**Publish later:** next to **Publish** click **Immediately**, choose the date and time, then click **Schedule**.',
 '**Correct a post:** **News → All News**, click the title, make the change and click **Update**.',
 '**Remove a post:** hover over it in **All News** and click **Trash** (it can be restored from Trash for 30 days).'])

h2('D. Events')
para('**Where events appear:** the **Events** page (cisternofhopefoundation.org/events/).')
steps(['Go to **Events → Add New**.',
 'Type the event name as the **title**, for example **Children\'s Quarterly Outreach – March 2027**.',
 'Describe the event in the text area: who it is for, what will happen and how to take part.',
 'Click **Set featured image** and add a photo.',
 'Scroll down to **Event details** and fill in the boxes in the table below.',
 'Click **Publish**.'])
table(['Box','What to type','Example'],[
 ['Date','Pick the day from the calendar.','14/03/2027'],
 ['Start time / End time','Times as you want visitors to see them.','9:00 am / 1:00 pm'],
 ['Venue','Where it takes place.','Deliverance Church Kabete N'],
 ['People reached (recorded)','**Leave empty before the event.** Afterwards, enter only the number in the attendance register.','120'],
 ['Activities','One activity per line.','Hot meal\nCounselling sessions\nGames and fun activities']],[4.2,7.8,5])
callout('tip','**After the event**, open it again, fill in **People reached**, add a sentence on how it went and a few photos, then click **Update**. Past events become a record of the Foundation\'s work.')

h2('E. Donations (online giving)')
para('Donations are made on the **Support Our Work** page through **Paystack** (card or M-Pesa, once or monthly). Use this table to find the right place for each task:')
table(['I want to…','Where','How'],[
 ['Change the amount buttons on the form','**Foundation → Giving**','Edit **Suggested amounts (KES)**, separated by commas, e.g. **500, 1000, 2500, 5000**. Click **Save Changes**.'],
 ['Change the amount already selected','**Foundation → Giving**','Edit **Pre-selected amount (KES)**, e.g. **1000**. Click **Save Changes**.'],
 ['Change the wording on Support Our Work','**Pages → Support Our Work → Edit with Elementor**','Click the section, open **Texts**, type, click **Update** (Section 07).'],
 ['See who has given','**Foundation → Donations**','Every verified gift: name, amount, date, one-off or monthly.'],
 ['See all payments and monthly givers','**dashboard.paystack.com**','**Transactions** for payments, **Subscriptions** for monthly givers, **Payouts** for money sent to the bank.'],
 ['Refund a donation','**dashboard.paystack.com → Transactions**','Open the payment and click **Refund**, following the Donation Policy.']],[4.6,5,7.4])
callout('important','Never delete the **Donation form** from the Support Our Work page, never replace it with another form, and never paste the Paystack **secret key** (starts with sk_) into WordPress, email or WhatsApp. If **Foundation → Giving** does not say **Giving is live**, the form is still in test mode until Paystack approves the Foundation\'s account (Section 14, Going-live checklist).')

h2('F. Impact Stories')
para('**Where stories appear:** the **Impact Stories** page and the stories on the Impact and programme pages.')
steps(['Go to **Impact Stories → Add New**.',
 'Type a title that tells the change, for example **A mother in Uthiru starts her own tailoring business**.',
 'Write the story in the text area. A simple pattern works best: **the challenge → what we did → the change**.',
 'Click **Set featured image** and add a respectful photo (with consent).',
 'Scroll down to **Story details** and fill in the boxes in the table below.',
 'Tick **Consent confirmed**, then click **Publish**.'])
table(['Box','What to type','Example'],[
 ['Consent confirmed','Tick **only** when written, informed consent is held for the story and every photo.','✔'],
 ['Identity protected','Tick if names were changed or left out. Readers then see a short notice.','✔'],
 ['Location','The area.','Uthiru, Kiambu County'],
 ['Date of the work described','When it happened.','10/02/2027'],
 ['Related programme','Choose from the list.','Women & Youth Empowerment'],
 ['The challenge / What we did / The change','One or two sentences each.','She had skills but no machine… / We provided a sewing machine and training… / She now earns…'],
 ['Quote + Quote attribution','Only words really spoken and cleared; a first name or role only.','"Now I can pay school fees." + Programme participant']],[4.6,7,5.4])
callout('important','A story **without Consent confirmed cannot be published**: the website keeps it as a draft and explains why. This protects the dignity and privacy of the people the Foundation serves, especially children.')

h2('G. Video Stories')
para('**Where videos appear:** the **Video Stories** page (cisternofhopefoundation.org/videos/).')
steps(['**Upload the video first** to the Foundation\'s **YouTube** channel (or Facebook or Vimeo) and copy its link. This keeps the website fast. (Very short clips can instead be uploaded in **Media → Add New**: click the file and copy its **File URL**. MP4 works best.)',
 'Go to **Video Stories → Add New**.',
 'Type a title, for example **Feeding day for widows in Kabete**.',
 'Write two or three sentences about the video in the text area, and a one-line summary in the **Excerpt**.',
 'Paste the link into the **Video link** box, for example **https://www.youtube.com/watch?v=…**',
 'Click **Set featured image** and add a still photo as the thumbnail (1280 x 720 px).',
 'Click **Preview** to check the video plays, then **Publish**.'])
callout('note','The same consent rules as photos apply: everyone clearly recognisable, and every child\'s parent or guardian, must have agreed to appear. On YouTube, set the video to **Public** or **Unlisted** (not Private) or it will not play on the website.')

h2('Before you press Publish: quick checklist')
table(['✔','Check'],[
 ['☐','Title is short and clear; spelling checked.'],
 ['☐','Featured image added, with **alt text** and consent for anyone shown.'],
 ['☐','**Excerpt** filled in (one or two sentences).'],
 ['☐','The boxes below the text are filled in, with real, recorded figures only.'],
 ['☐','**Preview** checked, including on a phone.'],
 ['☐','After publishing, the page opened on the live website and looks right.']],[1,16])

# ================= 05 =================
h1('Basic Editing Skills')
para('WordPress uses an editor made of **blocks**. Every paragraph, heading, image, button or list is a separate block that you can click, type into, move or remove. Once you can do the tasks below, you can edit any part of the website.')
h2('A. Changing words on a page')
steps(['Go to **Pages → All Pages**, hover over the page name (for example **About**) and click **Edit**.',
 'Click inside the text you want to change and type, just as in Microsoft Word.',
 'To make words **bold**, select them and press **Ctrl + B** (Cmd + B on a Mac). For italic press **Ctrl + I**.',
 'Click **Preview** at the top right and choose **Preview in new tab** to see the result.',
 'Happy? Click **Update**. The change is live within a few seconds.'])
h2('B. Adding a paragraph, heading or list')
steps(['Click at the end of a paragraph and press **Enter**. A new empty block appears.',
 'Type **/** followed by the block name, for example **/heading**, **/list**, **/image** or **/button**, and press Enter.',
 'For a heading choose **H2** for a main section and **H3** for a sub-section. Never use H1; the page title is already the H1.',
 'Type your content and click **Update**.'])
h2('C. Adding a link')
steps(['Select the words to link (for example "read our annual report").',
 'Click the **link icon** in the small toolbar above the block (or press **Ctrl + K**).',
 'Paste the web address, or type part of a page name to search for it, and press **Enter**.',
 'Links to other websites may open in a new tab; links within the Foundation website should not.'])
h2('D. Adding or replacing an image')
steps(['Click where you want the image, type **/image** and press Enter. To replace an image, click it and choose **Replace** in the toolbar.',
 'Click **Upload** to choose a photo from your computer, or **Media Library** to use one already on the website.',
 'In the right-hand panel fill in **Alternative text**: a short, respectful description of the photo (see Section 11).',
 'Click **Update**.'])
h2('E. Adding a button')
steps(['Type **/buttons** and press Enter.','Type the button wording, for example **Support our work**.','Click the link icon on the button and choose the page it should open.','Click **Update**. The theme styles the button in the Foundation colours automatically.'])
h2('F. Moving, copying and deleting blocks')
bullets(['**Move:** click the block and use the up and down arrows in its toolbar, or drag the six-dot handle.',
 '**Duplicate:** click the three dots (⋮) in the toolbar and choose **Duplicate**.',
 '**Delete:** click the three dots (⋮) and choose **Delete**.'])
h2('G. Save draft, preview, publish, schedule')
table(['Button','Use it when'],[
 ['Save draft','You are not finished. Nothing is visible to the public.'],
 ['Preview','You want to check how the page looks before the public sees it.'],
 ['Publish / Update','You are ready for the change to go live.'],
 ['Schedule','In the right panel click the date next to **Publish** and choose a future date and time. The item goes live automatically.']],[4,13])
h2('H. Undoing a mistake (Revisions)')
steps(['Press **Ctrl + Z** straight away to undo the last change while still editing.',
 'For older changes, open the page and click **Revisions** in the right-hand panel.',
 'Use the slider to find the version you want and click **Restore This Revision**.'])
callout('important','Text inside square brackets, such as **[cohf_enquiry_form]** or **[cohf_programmes]**, is a "shortcode": a small instruction that inserts a ready-made feature such as a form or a list. Leave shortcodes exactly as they are. Deleting one removes that feature from the page.')

# ================= ELEMENTOR =================
h1('Editing Pages, the Header and the Footer in Elementor')
para('Since theme release 15.0, every main page of the website can also be edited **visually in Elementor**, the free page editor (no paid version is needed). You see the page exactly as visitors do, click the part you want to change and type. The design, colours, giving form, shop and security work exactly as before: Elementor only changes **how you edit**, not how the website works.')
callout('note','Elementor is built **on top of** the Foundation theme. Each section of each page (for example the About page banner, or the Support page donation section) is a ready-made **Cistern of Hope widget** that already carries the Foundation design. You change its words and photos; you do not have to design anything.')
h2('A. Which pages use Elementor')
table(['Area','Edited in','Where to start'],[
 ['Main pages: Home, About, Leadership & Governance, Strategic Journey, Partners, Accountability, Programmes, Impact, Our Approach, Gallery, Resources, Get Involved, Support Our Work, Contact','Elementor','**Pages → All Pages → Edit with Elementor**, or **Foundation → Elementor**'],
 ['Legal pages: Privacy Policy, Terms of Use, Refunds & Returns, Delivery, Donation Policy','Elementor','**Pages → All Pages → Edit with Elementor**'],
 ['Site header (logo, menu, Support Our Work button) and site footer','Elementor templates','**Templates → Saved Templates**, or the links on **Foundation → Elementor**'],
 ['Programmes, Impact Stories, News, Leadership, Partners, Reports, Gallery photos','Normal WordPress screens','Their own menu items (Section 10). Elementor pages list them automatically.'],
 ['Hope Market shop, cart, checkout and products','WooCommerce','**Products** (Section 13). Never open these pages in Elementor.']],[6.2,3.2,7.6])
h2('B. Opening a page in Elementor')
steps(['Go to **Pages → All Pages**, hover over the page name and click **Edit with Elementor**. (You can also go to **Foundation → Elementor** and click **Edit with Elementor** next to the page.)',
 'Wait for the editor to load. The page appears on the right and the **editing panel** on the left.',
 'Move the mouse over the page. Each section shows a thin blue outline with its name, for example **About: Page banner** or **Support: Donation form**.',
 'Click the section you want to change. The left panel now shows that widget\'s settings.'])
h2('C. Changing words: the Texts panel')
steps(['Click the section on the page.',
 'In the left panel, on the **Content** tab, open **Texts**. Every heading, sentence, label and button wording in that section has its own box, in the order it appears on the page.',
 'Click in a box and type. The page preview changes as you type.',
 'Leave a box **empty** to go back to the wording set in **Foundation → Site Text** (the standard wording).',
 'Click **Publish** / **Update** (bottom of the left panel) to make the change live.'])
callout('tip','Short is better. Headings work best in under ten words, and button wording in two to four words (for example **Give monthly**). Check the page on a phone after a big change (see F below).')
h2('D. Changing photos: the Photos panel')
steps(['Click the section that holds the photo.',
 'On the **Content** tab open **Photos**. Each photo slot in that section is listed with a small preview.',
 'Click the preview, then **Upload files** (or choose one already in the **Media Library**). Prepare the photo first as described in Section 11: the right size, a person-respecting choice and **Alternative text**.',
 'Click **Insert Media**. The new photo appears in the preview straight away.',
 'To go back to the original photo, clear the slot (the bin icon) and the theme\'s default photo returns.',
 'Click **Update**.'])
h2('E. Adding, moving and removing sections: the Cistern of Hope widgets')
para('Click the **+** (or the grid icon at the top of the left panel) to open the widget list. The **Cistern of Hope** category holds every section of every page, named **Page: Section** (for example **Home: Our approach** or **Impact: Figures**), plus **13 building blocks** that can be used on any page.')
table(['Building block','What it adds'],[
 ['Site header / Site footer','The logo, menu and Support button; the footer with contacts and links. Used by the header and footer templates.'],
 ['Hero slider','The large photo slideshow at the top of the homepage.'],
 ['Call-to-action band','A coloured band with a heading and up to two buttons.'],
 ['Impact figures','The impact numbers, taken from Appearance → Customise → Impact figures.'],
 ['Enquiry form','The protected contact / enquiry form.'],
 ['Donation form (Paystack)','The secure giving form, connected to Foundation → Giving.'],
 ['Programme, story and news lists','Lists filled automatically from their own menus.']],[5,12])
steps(['**Add:** drag a widget from the list onto the page, between two sections, then fill in its Texts and Photos.',
 '**Move:** hover over a section, then drag it by its handle, or use the **Navigator** (Ctrl + I) to drag it up or down the list.',
 '**Duplicate or delete:** right-click the section and choose **Duplicate** or **Delete**.',
 '**Style** (optional): the **Style** tab lets you change the background, spacing, colours and text size of a section. Use sparingly; the Foundation colours are already applied.'])
callout('important','Never delete the **Donation form (Paystack)** widget from Support Our Work, or the **Enquiry form** from Contact and Get Involved. Do not use Elementor\'s own form or payment widgets for giving: donations must go through the Foundation\'s secure Paystack form.')
h2('F. Checking on a phone, then publishing')
steps(['At the bottom of the left panel click the **screen icon** (Responsive mode) and choose **Tablet** or **Mobile** to see the page at that size.',
 'Text and photo changes apply to all sizes. If something looks crowded on a phone, shorten the wording rather than changing sizes.',
 'Click **Update** to publish. Then open the page in a private window to check the live version.'])
h2('G. Editing the header and the footer')
para('The header (logo, menu, Support Our Work button and basket) and the footer (contacts, links and copyright) appear on every page. They are kept in two **Elementor templates**, so a change made once shows everywhere.')
steps(['Go to **Templates → Saved Templates** (or **Foundation → Elementor**, section **Header and footer**).',
 'Hover over **Site header (Cistern of Hope)** or **Site footer (Cistern of Hope)** and click **Edit with Elementor**.',
 'Click the header or footer and open **Texts**: for example the Support Our Work button wording, the menu label, or the footer headings and short description.',
 'Click **Update**. The change appears on every page.'])
callout('note','The **menu links** themselves are managed in **Appearance → Menus**, and the **phone, email, address and social links** in **Foundation → Organisation details** (Section 09). The logo is in **Appearance → Customise → Site Identity**. The header and footer pick these up automatically.')
h2('H. Undoing a change')
bullets(['**While editing:** press **Ctrl + Z** (Cmd + Z on a Mac), or open **History** (clock icon at the bottom of the panel) and click an earlier step.',
 '**After publishing:** open **History → Revisions**, click an earlier version to preview it and choose **Apply**, then **Update**.',
 '**Leaving without saving:** close the editor and choose **Discard** if asked. Nothing changes on the live website.'])
h2('I. Switching back to the classic layout')
para('Each page can go back to its original, fixed design at any time, for example if a page has been changed beyond repair. Go to **Foundation → Elementor**, find the page and click **Use classic layout**. To rebuild it in Elementor from the current design, click **Set up Elementor editing** again. For the header and footer, choose **Theme default** in the **Header and footer** section and save.')
h2('J. Rules for Elementor')
bullets(['Do not install **Elementor Pro**, add-on packs or other page builders without asking Pimofy Digital.',
 'Do not change **Elementor → Settings** (fonts, colours, features). The set-up button chose them to keep the website fast and on-brand.',
 'Never open the **Shop, Cart, Checkout or My Account** pages in Elementor.',
 'Keep Elementor up to date like any other plugin (Section 17): back up first, update, then check Home, Support Our Work and a programme page.',
 'When in doubt, **close without saving** and ask.'])

# ================= 07 =================
h1('Page-by-Page Editing Guide')
para('This section lists every page on the website, what it contains and exactly where each part is edited. Most pages combine three sources: (1) wording you edit on the page itself, (2) lists filled automatically from a content type, and (3) fixed headings and labels set in **Foundation → Site Text**.')
image('/home/user/shots/programmes.jpg',15,'Figure 2: The Programmes page. Each card comes from an item under Programmes in the dashboard.')
h2('Main pages')
table(['Page & address','What it shows','Where to edit it'],[
 ['Home\n/','Hero slides, "Shop with purpose" (four random products), bookable services, our story timeline, vision and mission, Our approach (7 steps), featured programmes, impact figures and the latest stories.','Photos: **Appearance → Customise → Foundation photos**. Figures: **Customise → Impact figures**. Wording: **Foundation → Site Text**. Programmes, stories and products update automatically from their own menus.'],
 ['About\n/about/','Who we are, our story, vision, mission and values.','**Pages → About**. Vision and mission: **Foundation → Organisation details**.'],
 ['Leadership & Governance\n/leadership-governance/','Leaders grouped by board, executive and management.','Each person: **Leadership**. Introduction: **Pages → Leadership & Governance**.'],
 ['Our Strategic Journey\n/strategic-journey/','The 2026-2030 strategy, goals and timeline.','**Pages → Strategic Journey**.'],
 ['Partners\n/partners-overview/','Confirmed partners and what was achieved together.','Each partner: **Partners**. Introduction: **Pages → Partners**.'],
 ['Accountability\n/accountability/','Safeguarding, finance, complaints and feedback.','**Pages → Accountability**.'],
 ['Programmes\n/programmes-overview/','All twelve programme areas, numbered 01-12.','Each programme: **Programmes**. Introduction: **Pages → Programmes**.'],
 ['Single programme pages','Purpose, what we do, who it serves, where it runs, indicators and related stories.','**Programmes → [programme] → Edit** (fields below the editor).'],
 ['Impact\n/impact/','Reported figures, community programme figures and stories.','Figures: **Appearance → Customise → Impact figures**. Wording: **Pages → Impact**.'],
 ['Impact Stories\n/stories/','All published stories from the field.','**Impact Stories**.'],
 ['Our Approach\n/approach/','The seven-step pathway from support to self-reliance.','**Pages → Approach** and **Foundation → Site Text**.'],
 ['Gallery\n/gallery/','Photographs grouped by category, with before-and-after labels.','**Gallery photos**.'],
 ['Resources\n/resources-overview/','Reports, policies and publications to download.','**Reports** and **Resources**.'],
 ['Get Involved\n/get-involved/','Volunteering, partnering and other ways to help, with the enquiry form.','**Pages → Get Involved**.'],
 ['Support Our Work\n/support-our-work/','The Paystack donation form (one-off and monthly) and other ways to give.','Wording: **Pages → Support Our Work**. Amounts and keys: **Foundation → Giving**.'],
 ['Contact\n/contact/','Contact details and the enquiry form.','Details: **Foundation → Organisation details**. Wording: **Pages → Contact**.']],[4,6.5,6.5])
h2('Hope Market pages (WooCommerce)')
table(['Page & address','What it shows','Where to edit it'],[
 ['Shop\n/shop/','All products in random order, live search and categories.','**Products** (Section 13).'],
 ['Cart\n/cart/','The visitor\'s basket.','Automatic. Do not edit or delete.'],
 ['Checkout\n/checkout/','Delivery details and payment.','Automatic. Settings: **WooCommerce → Settings**.'],
 ['My Account\n/my-account/','Customers\' orders and addresses.','Automatic. Do not edit or delete.']],[4,6.5,6.5])
h2('Legal and policy pages')
table(['Page & address','What it shows','Where to edit it'],[
 ['Privacy Policy\n/privacy-policy/','How personal data is collected and protected (Kenya Data Protection Act, 2019).','**Pages → Privacy Policy**'],
 ['Terms of Use\n/terms-of-use/','Rules for using the website.','**Pages → Terms of Use**'],
 ['Refunds & Returns\n/refund-returns/','Hope Market refunds and returns.','**Pages → Refund and Returns**'],
 ['Delivery\n/delivery/','Delivery areas, times and costs.','**Pages → Delivery**'],
 ['Donation Policy\n/donation-policy/','How donations are used, receipts and refunds.','**Pages → Donation Policy**']],[4,6.5,6.5])
callout('important','Legal pages should be approved by the Foundation\'s leadership (and a lawyer where needed) before any change. Update the "last updated" date on the page whenever you change it.')
callout('note','Most main pages are now edited in Elementor (Section 07); a few use a special design template, shown under **Template** in the right-hand panel (for example "About" or "Support"). Never change a page\'s template or its address (slug), and never delete these pages: the menus and links depend on them.')

# ================= 07 =================
h1('Site-Wide Settings')
h2('A. Organisation details (phone, email, address, social media)')
para('These details appear in the header, footer, Contact page, WhatsApp button and the information search engines read. Change them once here and the whole website updates.')
steps(['Go to **Foundation → Organisation details**.',
 'Edit the groups you need: **Identity** (name, short name, motto, strapline, short description), **Vision and mission**, **Founding and registration**, **Contact** (postal address, telephone, WhatsApp number, email) and **Social media** (Facebook, Instagram, X, LinkedIn, YouTube, TikTok).',
 'For social media paste the full address starting with **https://**. Leave a box empty to hide that icon.',
 'For WhatsApp include the country code, for example **+254 182 751 610**.',
 'Click **Save details**.'])
h2('B. Site Text (theme wording)')
para('Headings, button labels and short sentences that are part of the design (for example on the homepage) are all edited in one place.')
steps(['Go to **Foundation → Site Text**.','Find the wording to change (press **Ctrl + F** to search the screen).','Type the new wording. Leaving a box empty restores the original wording.','Click **Save** and check the page on the website.'])
h2('C. Logo and site icon')
steps(['Go to **Appearance → Customise → Site Identity**.','Click **Change logo** and upload the new logo (transparent PNG, at least 600 px wide).','Under **Site Icon** upload a square image (512 x 512 px). This is the small icon in the browser tab.','Click **Publish**.'])
h2('D. Menus (top menu and footer)')
steps(['Go to **Appearance → Menus**.','Choose the menu from **Select a menu to edit** and click **Select**.','To add a page, tick it in the **Pages** box on the left and click **Add to Menu**. For a programme or another item use its box, or **Custom Links** for a web address.','Drag items up or down to change the order. Drag an item slightly to the right to place it in the drop-down under the item above.','Click **Save Menu**.'])
callout('tip','In **Foundation → Site guide**, the button **Add new photographs and menu links** fills empty photo slots and adds missing links to the main menu, and **Run site setup** recreates any missing pages or programmes. Neither button overwrites anything you have edited.')
h2('E. WhatsApp chat button and mobile action bar')
para('On phones, a quick-actions bar and a floating WhatsApp button let visitors call, chat or give in one tap. They use the WhatsApp number in **Foundation → Organisation details**. Ready-made messages (such as "I would like to give a donation" or "I would like to volunteer") are built in, and on a product page the message includes the product name.')

# ================= 08 =================
h1('Programmes, Stories, News & Other Content')
para('Each type of content has its own menu item and its own boxes (called "fields") below the main editor. Scroll down after the main text to fill them in.')
h2('A. Programmes')
steps(['Go to **Programmes → All Programmes** and click a programme to edit it, or **Add New**.',
 'Type the **title** and a short introduction in the main editor. Set a **Featured image** in the right-hand panel.',
 'Scroll down and complete the fields: **Programme number** (orders 01-12), **Strategic purpose**, **What we do** (one activity per line), **Who it serves**, **Quick answer (40-80 words)**, **Where it runs**, **How it is delivered**, **Current status**, **Facts last checked** (date), **Impact indicators** (one per line, verified figures only) and the optional **Call-to-action label and link**.',
 'Choose the **Programme area** in the right-hand panel.',
 'Click **Update** or **Publish**.'])
h2('B. Impact Stories')
steps(['Go to **Impact Stories → Add New**.',
 'Add a title, the story text and a featured image.',
 'Complete the fields: **Location**, **Date of the work described**, **Related programme**, **The challenge**, **What we did**, **The change**, **Quote** and **Quote attribution** (a role or first name only).',
 'Tick **Identity protected** if names were changed or withheld. A notice is then shown to readers.',
 'Tick **Consent confirmed** only when written, informed consent is held for the story and every image.',
 'Click **Publish**.'])
callout('important','A story without **Consent confirmed** cannot be published: the website returns it to draft and explains why. This protects the dignity and confidentiality of the people the Foundation serves. The **Consent** column in the stories list shows "Recorded" or "Not recorded".')
h2('C. News and Events')
steps(['Go to **News → Add New** or **Events → Add New**.',
 'Add a title, the text and a featured image.',
 'For events fill in **Date**, **Start time**, **End time**, **Venue**, **People reached (recorded)** from attendance records only, and **Activities** (one per line).',
 'Click **Publish**. The item appears on the News or Events listing automatically.'])
h2('D. Reports and Resources (PDF downloads)')
steps(['Upload the PDF first: **Media → Add New**, drop the file in, click it and choose **Copy URL to clipboard**.',
 'Go to **Reports → Add New** (or **Resources → Add New**) and type the title and a short summary.',
 'Paste the address into **Document file**. Type the **File size** shown to visitors (for example "2.4 MB"), the **Reporting period** and **Publication date**. For a Resource you may give an **External link** instead.',
 'Choose the **Year** and **Content type** in the right-hand panel and click **Publish**.'])
h2('E. Leadership profiles')
steps(['Go to **Leadership → Add New** (or edit an existing person).','Type the person\'s full name as the title and a short biography in the editor.','Fill in **Role title**, **Group** (for example Board or Executive) and **Role description**.','Set a professional head-and-shoulders photo as the **Featured image** (square, at least 600 x 600 px).','Click **Publish**.'])
h2('F. Partners')
steps(['Go to **Partners → Add New**.','Type the partner\'s name and a short description, and set their logo as the **Featured image**.','Fill in **Current or past partner**, **Headline**, **Partner type**, **Partnership period**, **What we accomplished together** (one per line), the optional **Headline figure** and **What the figure counts**, **Related programme** and **Website**.','Tick **Partnership confirmed in writing** only when the partner has agreed in writing to be named.','Click **Publish**.'])
callout('important','Never add a partner, donor or award that has not been confirmed in writing. Unconfirmed partners stay hidden and their page shows "not found".')

# ================= 09 =================
h1('Photos, Videos & the Gallery')
h2('Preparing photos before upload')
table(['Use','Recommended size','Tips'],[
 ['Hero / banner photo','1920 x 1080 px, landscape','Subject in the centre; no text inside the photo.'],
 ['Programme, story or news photo','1200 x 800 px','Bright, real photos of the Foundation\'s work.'],
 ['Leadership photo','800 x 800 px, square','Plain background, face clearly visible.'],
 ['Product photo','1000 x 1000 px, square','Plain light background, one product per photo.'],
 ['Partner logo','600 px wide, PNG','Transparent background where possible.']],[4.5,4.5,8])
bullets(['Keep each photo **under 300 KB**. Free tools such as **squoosh.app** or **tinypng.com** shrink photos with no visible loss. WebP is supported.',
 'Name files clearly before uploading, for example **school-fees-uthiru-2026.jpg**, not IMG_4521.jpg.',
 'Use only photos the Foundation owns or has permission to use, with consent for any identifiable child or vulnerable adult.'])
h2('Writing alternative text (alt text)')
para('Alt text is read aloud to visitors who are blind and helps Google understand the photo. The dashboard warns you when it is missing.')
table(['Good alt text','Poor alt text'],[['Women from the Uthiru enterprise group displaying beaded jewellery at a market stall','image1, photo, IMG_4521'],['Pupils in school uniform holding new supply packs','Poor children']],[8.5,8.5],first_bold=False)
h2('Adding a photo to the Gallery')
steps(['Go to **Gallery photos → Add gallery photo**.','Type a short title. Click **Choose photo** in the right-hand panel, upload or select the photo and add its alt text.','Choose a **Photo category** in the right-hand panel.','Optionally add a video link in the **Video (optional)** box.','Click **Publish**.'])
h2('Video Stories')
steps(['Upload the video to the Foundation\'s YouTube channel first; this keeps the website fast.','Go to **Video Stories → Add New**, add a title and short description, and paste the YouTube link in the video box.','Set a thumbnail as the **Featured image** and click **Publish**.'])

# ================= 10 =================
h1('Impact Figures')
para('The numbers on the homepage and Impact page (for example "6 women supported to establish small businesses" or "~200 children receiving sanitary pads each month") are edited in one place, so they always match everywhere.')
steps(['Go to **Appearance → Customise → Foundation → Impact figures**.',
 'There are two groups: **Reported reach** and **Community programme**. Each figure has a **Number**, an optional sign **Before the number** (such as ~ or +), a **Label** and a **Note**.',
 'Change only the figure that has changed, using the Foundation\'s latest verified records.',
 'The preview on the right updates immediately. Click **Publish** to save.'])
callout('important','Only publish verified figures. The website labels them as **current reported programme figures, not lifetime totals**. Leaving a field empty keeps the current wording.')

# ================= 11 =================
h1('The Hope Market Shop')
image('/home/user/shots/hope-market-shop.jpg',15,'Figure 3: The Hope Market shop page')
para('The Hope Market sells crafts and fashion made in Kenya, and bookable services from the women and youth the Foundation supports. Sales fund women\'s and youth enterprise, school fees and monthly sanitary pads.')
h2('A. Adding a new product')
steps(['Go to **Products → Add New Product**.',
 'Type the **product name** and a full description (materials, size, colour, who made it).',
 'Scroll to **Product data**. Leave the type as **Simple product** and enter the **Regular price** in KES. For a sale, enter a lower **Sale price** (you can schedule start and end dates).',
 'Open the **Inventory** tab, tick **Track stock quantity** and enter how many are available, so the item shows "Out of stock" automatically when sold out.',
 'Open the **Shipping** tab and enter the weight if delivery charges depend on it.',
 'Type one or two sentences in **Product short description** (shown near the price).',
 'In the right-hand panel choose the **Product categories**, set the main **Product image** and add more photos in **Product gallery**, each with alt text.',
 'Click **Publish**. The product appears in the shop and may appear in the homepage "Shop with purpose" section.'])
h2('B. Editing, hiding or deleting a product')
bullets(['**Change price or stock:** Products → All Products → hover → **Quick Edit**, change the value and click **Update**.',
 '**Hide for a while:** open the product, set **Status** to **Draft** in the right-hand panel and click **Update**.',
 '**Delete:** hover and click **Trash**. Items in Trash can be restored for 30 days.'])
h2('C. Bookable services')
para('Services such as photo framing or custom tailoring are added as products in a services category, with the provider\'s name and what is offered in the description. Visitors can order them or ask about them on WhatsApp.')
h2('D. Categories')
steps(['Go to **Products → Categories**.','Type a name (for example "Beadwork"), choose a parent category if needed, add a short description and click **Add new category**.','Assign products to it from each product\'s edit screen.'])
h2('E. Processing an order')
steps(['When an order arrives the Foundation receives an email. Go to **WooCommerce → Orders**.',
 'Click the order number to see the products, customer, delivery address and payment.',
 'Check the status. A paid order shows **Processing**; an unpaid one shows **Pending payment**.',
 'Pack and deliver the order, then change the **Status** to **Completed** and click **Update**. The customer receives an automatic email.',
 'Use **Order notes** on the right to record delivery details (for example rider name and time).'])
table(['Order status','Meaning','What to do'],[
 ['Pending payment','The customer has not finished paying.','Wait. Do not deliver.'],
 ['Processing','Paid and waiting for delivery.','Pack and deliver.'],
 ['On hold','Waiting for a manual payment to be confirmed.','Confirm the payment, then set to Processing.'],
 ['Completed','Delivered.','Nothing more.'],
 ['Cancelled / Failed','Payment did not go through or the order was cancelled.','Contact the customer if needed.'],
 ['Refunded','Money returned to the customer.','Record the reason in the order notes.']],[3.6,6.5,6.9])
h2('F. Orders on WhatsApp')
para('Visitors can also tap **Order on WhatsApp** on a product. The message arrives on the Foundation WhatsApp number with the product name and link. Record these orders in **WooCommerce → Orders → Add order** so that all sales are in one place.')
callout('note','Card and mobile-money payments in the shop are handled by Paystack and are never stored on the website. Shop payment methods are set in **WooCommerce → Settings → Payments** (Administrators only).')

# ================= 12 =================
h1('Online Giving with Paystack')
image('/home/user/shots/support-our-work.jpg',15,'Figure 4: The Support Our Work page with the giving form')
para('Donations on **Support Our Work** go through Paystack, a licensed payment company. Donors give by card or mobile money, once or monthly. Giving is kept completely separate from the shop: a donation never passes through the cart, and the amount is always checked on the server for safety.')
h2('A. How a donation works')
steps(['The donor chooses an amount (from KSh 50) and one-off or monthly.','They pay in Paystack\'s secure checkout window.','Paystack tells the website the payment succeeded (a secure "webhook"). The website double-checks with Paystack and records the gift.','The donor sees a thank-you message and receives a Paystack receipt by email.'])
h2('B. Giving settings')
steps(['Go to **Foundation → Giving**. The top of the page says whether **Giving is live**.',
 '**Paystack public key:** from the Paystack dashboard, **Settings → API Keys & Webhooks**. Paste the public key (it starts with **pk_live_**) only.',
 '**Suggested amounts (KES):** the amount buttons on the form, separated by commas, for example 500, 1000, 2500, 5000.',
 '**Pre-selected amount (KES):** the amount already selected when the page opens.',
 '**Monthly giving plan code:** optional. Create a monthly Plan in Paystack and paste its code here. Leave it blank to offer one-off gifts only.',
 '**Webhook URL:** copy the address shown and paste it into Paystack under **Settings → API Keys & Webhooks → Webhook URL**.',
 'Click **Save Changes**.'])
callout('important','The Paystack **secret key** (it starts with sk_live_) must never be pasted into WordPress, emailed or sent on WhatsApp. The developer keeps it in the server file wp-config.php. If you think it has been exposed, generate a new key in Paystack straight away and inform Pimofy Digital.')
h2('C. Viewing donations')
bullets(['**On the website:** the donation records in **Foundation → Giving** list every verified gift.',
 '**On Paystack:** log in at **dashboard.paystack.com**. Use **Transactions** for every payment, **Customers** for donors, **Subscriptions** for monthly givers and **Payouts** for transfers to the Foundation\'s bank account.',
 '**Refunds:** in Paystack open the transaction and click **Refund**, following the Donation Policy.'])
h2('D. Going-live checklist')
para('The Foundation\'s Paystack business account has been submitted to Paystack for activation. Once Paystack approves it, Pimofy Digital completes these steps:')
table(['#','Step','Done'],[
 ['1','Paystack approves the account and the **Live mode** switch becomes available.','☐'],
 ['2','Pimofy Digital (Moses Munyi) is invited in Paystack → Settings → Team with the Developer role.','☐'],
 ['3','Live public key saved in Foundation → Giving; live secret key stored in wp-config.php.','☐'],
 ['4','Webhook URL set in Paystack: https://cisternofhopefoundation.org/wp-json/cohf/v1/paystack','☐'],
 ['5','Monthly giving Plan created in live mode and its code saved in Foundation → Giving.','☐'],
 ['6','A small real donation (KSh 50) made, seen in the donation records, then refunded.','☐'],
 ['7','Test keys removed and the shop payment method switched to the live keys.','☐']],[1,14,2])

# ================= 13 =================
h1('Contact Forms & Enquiries')
para('The enquiry form on the Contact and Get Involved pages lets visitors choose the type of message: **General enquiry**, **Partnership enquiry**, **Volunteer enquiry**, **Supporting our work**, **Media enquiry** or **Complaint or feedback**.')
bullets(['Messages are emailed to the Foundation email address in **Foundation → Organisation details**.',
 'Emails are sent through an email (SMTP) plugin so that they reach the inbox rather than spam.',
 'Spam is blocked automatically (hidden traps, time checks and limits on repeated messages), so visitors never face an "I am not a robot" puzzle.',
 'Aim to reply to every enquiry within **two working days**, and to complaints in line with the Accountability policy.'])
callout('tip','If messages stop arriving, check the spam folder first, then send yourself a test message from the Contact page. If it still does not arrive, contact Pimofy Digital (Section 22).')

# ================= 14 =================
h1('Search Engines (SEO) with Rank Math')
para('SEO (search engine optimisation) helps people find the Foundation on Google when they search for things like "NGO in Nairobi" or "sanitary pads donation Kenya". Search-friendly titles, descriptions and structured information are already built in; Rank Math lets you fine-tune them.')
h2('Changing how a page appears on Google')
steps(['Open the page, programme, story or product in the editor.','Click the **Rank Math** icon at the top right, or scroll to the Rank Math box.','Click **Edit Snippet**. Change the **Title** (about 50-60 characters) and the **Description** (about 140-160 characters).','Add a **Focus keyword**: the main phrase people would search for.','Click **Update**. Your own wording always takes priority over the automatic wording.'])
h2('Good habits')
bullets(['Write for people first: clear, honest and specific wording about Kenya, Nairobi, Uthiru and Kabete.','Publish news and stories regularly; fresh content helps the Foundation rank higher.','Give every image good alt text.','Use H2 and H3 headings in order, never H1 inside the text.','Do not change the address (slug) of an existing page; old links and Google results would break.'])

# ================= 15 =================
h1('Plugins')
para('Plugins are add-ons that give WordPress extra abilities. This website is deliberately built with **very few plugins**: most features (giving, forms, gallery, security and speed) are built into the custom theme. Fewer plugins means a faster and safer website.')
table(['Plugin','What it does','Notes'],[
 ['WooCommerce','Runs the Hope Market: products, cart, checkout and orders.','Essential. After updating, check that the shop and checkout still work.'],
 ['Paystack WooCommerce Payment Gateway','Lets shop customers pay by card or mobile money.','Essential for the shop. Keys are in WooCommerce → Settings → Payments.'],
 ['Elementor','Visual editing of every page, the header and the footer (Section 07).','Essential since release 15.0. Free version; do not change its settings.'],
 ['Rank Math SEO','Search-engine titles, descriptions and sitemap.','The theme feeds its keyword work into Rank Math.'],
 ['WP Mail SMTP','Sends website emails (orders, enquiries, receipts) through a proper mail server so they reach the inbox.','Essential for forms and order emails. Do not change its settings without Pimofy Digital.'],
 ['WPForms Lite','Builds extra forms, for example event registration or surveys.','The enquiry and donation forms are built into the theme. Never replace them with WPForms.'],
 ['MailPoet','Newsletters and email updates to subscribers, sent from WordPress.','Only email people who agreed to receive updates (Kenya Data Protection Act, 2019).'],
 ['Akismet Anti-spam','Filters spam comments and form entries.','Installed but not switched on. It needs a key from akismet.com. The theme forms already have their own spam protection.'],
 ['Vibe AI – MCP Server for WordPress','Lets approved AI assistants (such as Claude or ChatGPT) connect to the website to read and manage content.','Powerful: it acts with the access of the account that connects it. Keep it only while Pimofy Digital uses it, never share its connection details, and deactivate it when not in use.'],
 ['Hello Dolly','WordPress\'s sample plugin; it shows a song lyric in the dashboard.','Not needed. Safe to delete.']],[4.3,6.5,6.2])
callout('important','Two plugins this manual relies on are **not yet installed**: **Two Factor** (needed for the two-step verification described in Section 03; an Administrator installs it with the **Install Two Factor** button in the dashboard) and **LiteSpeed Cache** (recommended for speed on the LiteSpeed server, and safe for the giving form). Ask Pimofy Digital to install them.')
callout('note','Online giving on Support Our Work does **not** use a plugin: it is built into the theme and connects directly to Paystack. You can see the exact list of plugins at any time in **Plugins → Installed Plugins**.')
h2('Updating plugins safely')
steps(['Make sure a recent **backup** exists (Section 18).','Go to **Dashboard → Updates** or **Plugins → Installed Plugins**. Plugins with an update show a notice.','Update **one plugin at a time** with **Update now**.','After each update, open the homepage, Support Our Work, the shop and one product to check everything looks right.','If something breaks, note which plugin you just updated and contact Pimofy Digital.'])
h2('Rules for plugins')
bullets(['Do not install new plugins without asking Pimofy Digital. A poorly made plugin can slow the website or open a security hole.','Elementor (free) is the only page builder used. Never install a second page builder (such as Divi or WPBakery) or Elementor add-on packs; they would conflict.','Never install "nulled" (pirated) premium plugins. They often contain malware.','Delete plugins that are deactivated and no longer needed.'])

# ================= 16 =================
h1('Routine Care & Maintenance')
table(['How often','Task','Who'],[
 ['Daily','Check new shop orders and enquiries; reply to WhatsApp messages.','Shop / communications staff'],
 ['Weekly','Publish at least one news item, story or photo set. Check for plugin updates. Complete delivered orders.','Website editor'],
 ['Weekly','Check that Paystack transactions match the donation records.','Finance'],
 ['Monthly','Update stock and prices. Review impact figures. Check every page on a phone. Remove old drafts.','Website editor'],
 ['Monthly','Review users: remove anyone who has left; check that everyone shows two-step "On" in Users.','Administrator'],
 ['Quarterly','Add new reports. Review Leadership and Partners. Test the contact form and a small donation.','Administrator'],
 ['Quarterly','Download a full backup and keep a copy away from the server (for example in the Foundation\'s Google Drive).','Administrator / Pimofy Digital'],
 ['Yearly','Renew the domain name and hosting before they expire. Review the legal pages. Publish the annual report.','Administrator']],[2.6,10.4,4])
h2('Backups')
bullets(['The hosting control panel (cPanel) has a backup tool. A full backup includes the files and the database.','Keep at least the last **three** backups, with one stored away from the hosting server.','Take a fresh backup before any large change, such as a theme update or several plugin updates.','A backup is only useful if it can be restored: ask Pimofy Digital to test a restore once a year.'])
h2('Domain, hosting and email renewals')
para('The website stops working if the domain or hosting expires. Keep the renewal dates, account owner and login details for the domain registrar, hosting and email in the Foundation\'s secure password manager, and set a calendar reminder one month before each renewal.')

# ================= 17 =================
h1('Troubleshooting & FAQs')
table(['Problem','What to do'],[
 ['I changed something but cannot see it on the website.','Refresh with **Ctrl + F5**, or open the page in a private window. If LiteSpeed Cache has been installed, click **LiteSpeed Cache → Purge All** in the admin bar.'],
 ['I cannot log in.','Check Caps Lock and use **Lost your password?**. After several wrong attempts the login locks for a short time; wait 15 minutes and try again.'],
 ['I lost my phone with the authenticator app.','Log in with one of your **recovery codes**, then set the app up again on the new phone. With no codes, ask an Administrator or Pimofy Digital.'],
 ['A story will not publish and goes back to draft.','Tick **Consent confirmed** (only if written consent is held) and publish again.'],
 ['A partner does not appear on the Partners page.','Tick **Partnership confirmed in writing** and click Update.'],
 ['The donation form is missing on Support Our Work.','The page shows contact details instead when the Paystack public key is missing. Check **Foundation → Giving**.'],
 ['A donor paid but the gift is not in the records.','Find the payment in Paystack → Transactions. If it is there, check the Webhook URL in Paystack, and send Pimofy Digital the transaction reference.'],
 ['A photo looks stretched or too large.','Resize it to the recommended size (Section 11) and replace it.'],
 ['The website shows "There has been a critical error".','Do not change anything else. Note what you did last (for example "updated plugin X") and contact Pimofy Digital straight away.'],
 ['I deleted a page or product by mistake.','Go to **Pages → Trash** or **Products → Trash** and click **Restore**.'],
 ['Enquiry emails are not arriving.','Check spam, then the email address in Organisation details, then contact Pimofy Digital.']],[5.5,11.5])

# ================= 18 =================
h1('Do Not Touch: Protected Areas')
para('These areas control how the website works. Changing them can take the website offline, stop donations or break the shop. If a change is ever needed, please ask Pimofy Digital.')
table(['Area','Why it is protected'],[
 ['Appearance → Themes','Never activate another theme or delete "COHF Base" (the parent theme). The website depends on both.'],
 ['Theme and plugin file editors','Switched off on purpose for security. Code changes are made and tested by the developer.'],
 ['Settings → Permalinks','Changing this breaks every link on the website and in Google.'],
 ['Shop, Cart, Checkout, My Account and Support Our Work pages','Used by WooCommerce and Paystack. Do not delete them or change their address.'],
 ['A page\'s Template setting','Changes the whole design of that page.'],
 ['Paystack secret key and wp-config.php','Payment security. Kept on the server by the developer only.'],
 ['WooCommerce → Settings → Advanced','Controls the checkout pages and connections.'],
 ['Two-step verification','Never turn it off for any staff account.'],
 ['The Administrator role','Give it to as few people as possible.']],[5.5,11.5])

# ================= 19 =================
h1('Technical Reference')
para('This section is for a future developer or IT support person. Day-to-day editors can skip it.')
table(['Item','Details'],[
 ['Repository','github.com/moselanto/cisternofhopefoundation (branch main): README, AGENTS.md (rules for anyone changing code), ARCHITECTURE-ESSENTIALS.md, ARCHITECTURE.md (module reference and changelog), PRD.md (features that must not regress) and SECURITY-AUDIT.md.'],
 ['Themes','cohf/ COHF Base parent theme (never activated directly) and cohf-child/ the active theme, release 15.0.1. Every inc/ module loads on every request. Elementor integration in inc/elementor/ (97 section widgets and 13 building blocks generated by scripts/build-elementor-widgets.py; see docs/ELEMENTOR.md).'],
 ['Stack','WordPress 6.2+, PHP 8.0+, classic theme with an Elementor layer (classic page templates remain the fallback), deferred vanilla JavaScript, self-hosted fonts, LiteSpeed server.'],
 ['Content types','cohf_programme, cohf_story, cohf_video, cohf_news, cohf_event, cohf_report, cohf_resource, cohf_leader, cohf_partner, cohf_photo and the WooCommerce product.'],
 ['Giving','inc/giving.php (settings), inc/giving-checkout.php (REST initialise, nonce), inc/giving-records.php (verify, webhook, records). Endpoints /wp-json/cohf/v1/initialize, /giving-nonce and /paystack (HMAC-SHA512 signature).'],
 ['wp-config.php constants','COHF_PAYSTACK_SECRET_KEY, FORCE_SSL_ADMIN, DISALLOW_FILE_EDIT, COHF_REQUIRE_2FA (emergency only), COHF_BEHIND_PROXY / COHF_BEHIND_CLOUDFLARE (only if applicable).'],
 ['Deployment','Commits do not deploy automatically. Run php -l on changed files, bump COHF_CHILD_VERSION in functions.php and Version in style.css, commit, upload the theme folder to hosting, then check Home, Support Our Work and a programme page on a phone.'],
 ['Records','Record every change in ARCHITECTURE.md (changelog) and security changes in SECURITY-AUDIT.md.']],[4,13])

# ================= 20 =================
h1('Support, Contacts & Handover Sign-Off')
h2('Support contacts')
table(['For','Contact'],[
 ['Website support, changes and training','Moses Munyi, Pimofy Digital LLP: moses@pimofydigital.com, +254 703 201 241'],
 ['Payments and payouts','Paystack support: support@paystack.com (dashboard.paystack.com)'],
 ['Domain and hosting','The Foundation\'s hosting provider (details kept in the Foundation password manager)'],
 ['Foundation website administrator','Name: ____________________   Phone: ____________________']],[5.5,11.5])
para('When reporting a problem, please include the page address, what you were trying to do, what happened, a screenshot and the time. This helps us fix it quickly.')
h2('Handover checklist')
table(['#','Item handed over','Confirmed'],[
 ['1','Foundation Administrator account created and two-step verification set up','☐'],
 ['2','Hosting control panel (cPanel) login details saved in the Foundation\'s password manager','☐'],
 ['3','Domain registrar account and renewal date confirmed','☐'],
 ['4','Foundation email accounts and passwords confirmed','☐'],
 ['5','Paystack business account owned by the Foundation, with Pimofy Digital as Developer','☐'],
 ['6','Google Search Console and Google Analytics access shared with the Foundation','☐'],
 ['7','Latest full backup taken and a copy given to the Foundation','☐'],
 ['8','Training session on this manual completed','☐'],
 ['9','This manual received in Word and PDF','☐']],[1,13.5,2.5])
h2('Sign-off')
t=d.add_table(rows=4,cols=2); tbl_borders(t)
for i,h in enumerate(['HANDED OVER BY','RECEIVED BY']):
    c=t.rows[0].cells[i]; set_cell_bg(c,PURPLE); cell_text(c,h,white=True,size=9)
for r,(a,b) in enumerate([('Name: Moses Munyi, Pimofy Digital LLP','Name: ______________________________'),('Signature: __________________________','Signature: __________________________'),('Date: ______________________________','Date: ______________________________')],1):
    cell_text(t.rows[r].cells[0],a,size=9.5); cell_text(t.rows[r].cells[1],b,size=9.5)
set_widths(t,[8.5,8.5]); sp=d.add_paragraph(); spacing(sp,0,200)
para('Thank you for the privilege of building and caring for the Cistern of Hope Foundation website. We remain available for support, training and future improvements.',after=80)
p=d.add_paragraph(); spacing(p,0,40); rpr(p.add_run('Kind regards,'),color=DARK)
p=d.add_paragraph(); spacing(p,0,20); rpr(p.add_run('Moses Njeru Munyi'),bold=True,color=DARK)
p=d.add_paragraph(); spacing(p,0,20); rpr(p.add_run('Pimofy Digital LLP, Nairobi, Kenya'),color=GREY)
p=d.add_paragraph(); spacing(p,200,0); p.alignment=1; rpr(p.add_run('Together for a lasting change.'),italic=True,color=TEAL,size=10)
d.core_properties.title='Cistern of Hope Foundation - Website Handover & Editing Manual'
d.core_properties.author='Moses Munyi, Pimofy Digital LLP'
os.makedirs('/home/user/out',exist_ok=True)
d.save(OUT); print('saved')
