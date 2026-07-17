s1=input("enter a string")
count=0
for x in s1:
    if x in ['a','e','i','o','u','A','E','I','O','U']:
        count+=1
print("no of vowel in string is:",count)