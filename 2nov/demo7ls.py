a=[12,43,54,23,65,76,3,3,3,3,3,3,3,3,3,3]
print(a)

print("===========insert==================")
a.insert(2,100)  # 100 is a value and 2 is index
print(a)
a.insert(40,200) # 40 is a index and 200 is value but it is not give error add in last.
print(a)

print("================count====================")
print(a.count(3))  # 3 is a value and it is count how many times it is present in list  

print("================clear====================")
a.clear()
print(a)

print("================append===================")
a.append(110)
a.append(120)
a.append(121)
print(a)

print("=================index====================")
print(a.index(120))  # 120 is a value and it is give index of that value in list