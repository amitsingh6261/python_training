n=int(input("Enter a number: "))
temp=n
res=0
print("The number is:",n)
while(n!=0):
    a=n%10
    res=(res*10)+a
    n=n//10
if(temp==res):
    print("The number is palindrome")

else:
    print("The number is not palindrome")  