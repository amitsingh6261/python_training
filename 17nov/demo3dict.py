#remove duplicate  
a=[11,22,33,44,55,11,22,66,77,88,99]
print(a)
x=list(dict.fromkeys(a))
print(type(x))
print(x)