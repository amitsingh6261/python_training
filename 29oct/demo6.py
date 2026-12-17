# armstrong number
n=int(input("Enter a number: "))
res=0
temp=n

while(n!=0):
    a=n%10
    res=(a**3)+res
    n=n//10
if res==temp:
    print("armstrong number")
else:
    print("not an armstrong number")    
