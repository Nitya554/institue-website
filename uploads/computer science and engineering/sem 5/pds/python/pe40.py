from bs4 import BeautifulSoup
# Sample HTML content
html_doc = """ <html>
<head><title>Sample Website</title></head>
<body>
<h1>Welcome to HTML Parsing</h1>
<p class="content">This is an example paragraph.</p>
<a href="https://example.com">Visit Example</a>
</body>
</html>
"""
soup = BeautifulSoup(html_doc, 'html.parser')
# Extract title
print("Title of page:", soup.title.string)
# Extract heading
print("Heading:", soup.h1.string)
# Extract paragraph
print("Paragraph:", soup.p.string)
# Extract link and its text
link = soup.a
print("Link text:", link.string)
print("Link URL:", link['href'])