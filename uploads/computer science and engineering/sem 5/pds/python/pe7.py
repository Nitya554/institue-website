list=[10,20,30,40,50,60,70,50,90,100]
list1=[45,67,54,67,87,45,78]
for a in list:
    print(a)
print(23 in list)
print("reverse list:",list[::-1])
res=list.copy()
print("copy:",res)
print("count:",list.count(50))
list.remove(50)
print("remove:",list)



even_no=[]
odd_no=[]
for a in list:
    if a%2==0:
        even_no.append(a)
    elif a%2!=0:
        odd_no.append(a)
print("even:",even_no)
print("odd:",odd_no)

print("3rd element",list[2])
print("5th element",list[4])

list.clear()
print(list)

