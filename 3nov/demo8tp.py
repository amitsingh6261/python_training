a=(1,2,3,3,4,56)
print(a)

# a.append(33)  #attributeError

# convert tuple to list
b=list(a)
b.append(33)
print(b)

# convert list to tuple
a=tuple(b)
print(a)