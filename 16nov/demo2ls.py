# by list comprehenssion
n=int(input("enter the limit"))
num=[i for i in range(1,n+1)]
print(num)


# square of list data
num=[i*i for i in range(1,11)]
print(num)


# by list comprehenssion even no.
num=[i for i in range(1,n+1) if i%2==0]
print(num)


# by list comprehenssion odd no.
num=[i for i in range(1,n+1) if i%2!=0]
print(num)