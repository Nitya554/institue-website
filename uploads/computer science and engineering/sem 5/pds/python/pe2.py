print("***calculate discount based on selling price***")
order_amount=int(input("enter a order amount"))
if order_amount>100000:
    print("discount is 20%")
    
elif order_amount>50000 and order_amount<100000:
    print("discount is 10%")
    
elif order_amount<50000:
    print("discount is 5%")  