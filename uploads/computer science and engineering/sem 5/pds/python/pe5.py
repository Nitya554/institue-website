n=int(input("enter a no"))
a=0
b=1
count=0
if n<0:
    print("fibonacci",n)
elif n==1:
    print(a)
else:
    while count<n:
        print(a)
        c=a+b
        a=b
        b=c
        count+=1