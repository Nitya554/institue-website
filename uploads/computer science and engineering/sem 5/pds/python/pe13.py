def calculator(a,b):
    add=a+b
    sub=a-b
    mul=a*b
    div=a/b
    print("addition=",add)
    print("subtraction=",sub)
    print("multiplication=",mul)
    print("division=",div)
    return add,sub,mul,div
calculator(10,5)

def people(name,age=20):
    print("name=",name)
    print("age=",age)
    
people(name="nitya")