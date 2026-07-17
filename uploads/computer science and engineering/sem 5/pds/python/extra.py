from bs4 import BeautifulSoup
html_doc="""<html>
<head><title>html parsing</title></head>
</body>
<h1>welcome</h1>
<p class="content"> example </p>
<a href="http.''ex.com">visuble example </a>
</body>
</html>
"""

soup=BeautifulSoup(html_doc,'html.parser')

print(soup.title.string)
print(soup.h1.string)
print(soup.p.string)

link=soup.a
print(link.string)
print(link["href"])