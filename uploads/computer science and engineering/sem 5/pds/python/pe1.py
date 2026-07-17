print("***marksheet***")
rollno=int(input("enter a rollno"))
name=input("enter a name")
std=int(input("enter a std"))
maths=int(input("enter a maths mark:"))
english=int(input("enter a english mark:"))
hindi=int(input("enter a hindi mark:"))
science=int(input("enter a science mark:"))
chemistry=int(input("enter a chemistry mark:"))
total=maths+english+hindi+science+chemistry
avg=total/5
pec=(total/500)*100
print("averag=",avg)
print("total mark=",total)
print("pec=",pec) 