# string plaindrome or not

s=input("enter a string: ")
res=""
for i in s:
    res=i+res
print(res)
if (res==s):
    print("palindrome:=",res) 
else:
    print("not a palindrome:=",res)
