# search
a=[11,22,33,44,55,54,43,12,32,21]
print(a)
found=0

s=int(input("enter data to be found:= "))
for i in range(0,len(a)):
    if(a[i]==s):
        found=1
        break
if(found==1):
    print("element found at index-=>:",(i))
else:
    print("element not found")