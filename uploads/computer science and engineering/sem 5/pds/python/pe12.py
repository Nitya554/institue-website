f1 = open("nitya.txt", "r")
data=f1.read()
print(data)
f1.seek(0)

lines = f1.readlines() 
for line in lines: 
    print("Length of line:",len(line))
    f1.seek(0)
    
print("first 20 char:",f1.read(20))
f1.close()   

    
