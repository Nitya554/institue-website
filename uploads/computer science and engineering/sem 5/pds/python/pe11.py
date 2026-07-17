car={"brand":"ford", 
     "model":"mustang"}
print(car)

people={"name":"nitya",
        "surname":"patel",
        "Dob":2005}
print(people)

car["color"]="white"
print(car)

if "model" in car:
    print("yes,model is the key")
    
car.pop("model")
print(car)

print("merge",car | people)