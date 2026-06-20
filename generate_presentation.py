from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.enum.text import PP_ALIGN
from pptx.dml.color import RGBColor

# Create presentation
prs = Presentation()
prs.slide_width = Inches(10)
prs.slide_height = Inches(7.5)

# Define color scheme matching the website
PRIMARY_COLOR = RGBColor(9, 0, 182)  # Dark blue
SECONDARY_COLOR = RGBColor(10, 107, 176)  # Medium blue
ACCENT_COLOR = RGBColor(221, 219, 232)  # Light purple
TEXT_COLOR = RGBColor(0, 0, 0)
WHITE = RGBColor(255, 255, 255)

def add_title_slide(prs, title, subtitle):
    """Add a title slide"""
    slide = prs.slides.add_slide(prs.slide_layouts[6])  # Blank layout
    background = slide.background
    fill = background.fill
    fill.solid()
    fill.fore_color.rgb = PRIMARY_COLOR
    
    # Add title
    title_box = slide.shapes.add_textbox(Inches(0.5), Inches(2.5), Inches(9), Inches(1.5))
    title_frame = title_box.text_frame
    title_frame.word_wrap = True
    p = title_frame.paragraphs[0]
    p.text = title
    p.font.size = Pt(60)
    p.font.bold = True
    p.font.color.rgb = WHITE
    p.alignment = PP_ALIGN.CENTER
    
    # Add subtitle
    subtitle_box = slide.shapes.add_textbox(Inches(0.5), Inches(4.2), Inches(9), Inches(1.5))
    subtitle_frame = subtitle_box.text_frame
    subtitle_frame.word_wrap = True
    p = subtitle_frame.paragraphs[0]
    p.text = subtitle
    p.font.size = Pt(28)
    p.font.color.rgb = ACCENT_COLOR
    p.alignment = PP_ALIGN.CENTER
    
    return slide

def add_content_slide(prs, title, content_list):
    """Add a content slide with bullet points"""
    slide = prs.slides.add_slide(prs.slide_layouts[6])  # Blank layout
    background = slide.background
    fill = background.fill
    fill.solid()
    fill.fore_color.rgb = WHITE
    
    # Add header
    header_shape = slide.shapes.add_shape(1, Inches(0), Inches(0), Inches(10), Inches(1))
    header_shape.fill.solid()
    header_shape.fill.fore_color.rgb = SECONDARY_COLOR
    header_shape.line.color.rgb = SECONDARY_COLOR
    
    # Add title to header
    title_box = slide.shapes.add_textbox(Inches(0.5), Inches(0.2), Inches(9), Inches(0.8))
    title_frame = title_box.text_frame
    p = title_frame.paragraphs[0]
    p.text = title
    p.font.size = Pt(44)
    p.font.bold = True
    p.font.color.rgb = WHITE
    
    # Add content
    content_box = slide.shapes.add_textbox(Inches(0.8), Inches(1.5), Inches(8.4), Inches(5.5))
    text_frame = content_box.text_frame
    text_frame.word_wrap = True
    
    for i, item in enumerate(content_list):
        if i > 0:
            text_frame.add_paragraph()
        p = text_frame.paragraphs[i]
        p.text = item
        p.font.size = Pt(20)
        p.font.color.rgb = TEXT_COLOR
        p.level = 0
        p.space_before = Pt(6)
        p.space_after = Pt(6)
    
    return slide

# Slide 1: Title Slide
add_title_slide(prs, "BRAINWAVE INSTITUTE", "Engineering Excellence")

# Slide 2: About Us
add_content_slide(prs, "About Brainwave Institute", [
    "🎓 Premier engineering institute dedicated to excellence",
    "📚 Modern infrastructure with state-of-the-art laboratories",
    "👨‍🏫 Experienced faculty from industry and academia",
    "🌟 Industry-oriented curriculum focused on practical skills",
    "🚀 Strong placement record and alumni network"
])

# Slide 3: Why Choose Us
add_content_slide(prs, "Why Choose Brainwave?", [
    "✅ Comprehensive engineering programs aligned with industry standards",
    "✅ Hands-on learning with modern equipment and tools",
    "✅ Expert mentorship and career guidance",
    "✅ Industry partnerships and internships",
    "✅ Vibrant campus life with clubs and activities"
])

# Slide 4: Programs & Courses
add_content_slide(prs, "Our Engineering Programs", [
    "🔧 Mechanical Engineering",
    "💻 Computer Science & Engineering",
    "⚡ Electrical Engineering",
    "🏗️ Civil Engineering",
    "📡 Electronics & Communication Engineering"
])

# Slide 5: Admission Process
add_content_slide(prs, "Admission Process", [
    "📝 Step 1: Fill out the online application form",
    "📄 Step 2: Submit required documents (Marksheets, ID, Photos)",
    "✅ Step 3: Application review and confirmation",
    "💳 Step 4: Pay admission fee to confirm your seat",
    "🎯 Eligibility: 12th pass with PCM (Physics, Chemistry, Math)"
])

# Slide 6: Key Features
add_content_slide(prs, "Key Features", [
    "📊 Current Admissions: Open till September 30, 2025",
    "🏆 Industry-Experienced Faculty",
    "💡 Research & Innovation Centers",
    "🌐 Global Exposure & International Collaborations",
    "📈 100% Placement Assistance"
])

# Slide 7: Fee Structure
add_content_slide(prs, "Fee Structure", [
    "💰 Annual Tuition: Competitive and affordable rates",
    "📋 Flexible payment options available",
    "🎁 Merit-based scholarships",
    "🏦 Education loan assistance",
    "📞 Contact: admissions@college.edu for detailed fee breakdown"
])

# Slide 8: Student Support
add_content_slide(prs, "Student Support Services", [
    "💬 24/7 Chatbot assistance for inquiries",
    "📞 Dedicated admission helpdesk",
    "🎯 Career counseling and placement support",
    "📚 Academic mentorship programs",
    "🏥 Health and wellness facilities"
])

# Slide 9: Contact & Connect
slide = prs.slides.add_slide(prs.slide_layouts[6])
background = slide.background
fill = background.fill
fill.solid()
fill.fore_color.rgb = PRIMARY_COLOR

# Add contact info
contact_box = slide.shapes.add_textbox(Inches(1), Inches(2), Inches(8), Inches(3.5))
text_frame = contact_box.text_frame
text_frame.word_wrap = True

items = [
    "CONTACT US",
    "",
    "📧 Email: admissions@college.edu",
    "📞 Phone: +91-XXX-XXX-XXXX",
    "🌐 Website: brainwave.edu.in",
    "💬 Chat with us online for instant support"
]

for i, item in enumerate(items):
    if i > 0:
        text_frame.add_paragraph()
    p = text_frame.paragraphs[i]
    p.text = item
    if i == 0:
        p.font.size = Pt(44)
        p.font.bold = True
    else:
        p.font.size = Pt(22)
    p.font.color.rgb = WHITE
    p.alignment = PP_ALIGN.CENTER

# Save presentation
prs.save('Brainwave_Institute_Presentation.pptx')
print("✅ Presentation created successfully: Brainwave_Institute_Presentation.pptx")
