print("press 1 for addition")
print("press 2 for subtraction")
print("press 3 for multiplication")
print("press 4 for division")  
     
ch=int(input("enter your choice"))
a=int(input("enter the first number"))
b=int(input("enter second number")) 

if ch==1:
    print("addition is",a+b)
elif ch==2:
    print("subtraction is",a-b)
elif ch==3:
    print("multiplication is",a*b)
elif ch==4:
    print("division is",a/b)
else:
    print("invalid choice")