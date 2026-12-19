import sys
n=int(input("enter the number"))
found=0  # prime no "suppose"
if (n==1 or n==0):
    sys.exit("prime no")

for i in (2,n):
    if (n%i==0):
        found=1  # not prime no
        break
if (found==0):
    print("not prime no")
else:
    print("prime no")   