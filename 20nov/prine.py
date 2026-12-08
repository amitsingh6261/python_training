"""
l=[2,3,4,2,3,56,5]
l1=[]
for i in l:
 if l not in l1:
  l1.append(l)
print(l1)



def prime(n):

    if n <= 1:
        print("Not Prime Number")

    else:
        for i in range(2, n):
            if n % i == 0:
                print("Not Prime Number")
                break
        else:
            print("Prime Number")


n = int(input("Enter a number: "))

prime(n)

"""


a = int(input("Enter first number: "))
b = int(input("Enter second number: "))
c = int(input("Enter third number: "))

if (a > b and a < c) or (a < b and a > c):
        print("Middle Number:", a)

elif (b > a and b < c) or (b < a and b > c):
        print("Middle Number:", b)

else:
        print("Middle Number:", c)


