l1=[11,22,33,44,55,66]
print("original list",l1)
print("===========copy==========")
l2=l1.copy()
print("copylist",l2)
l1.append(100)
print("original list after modification",l1)
print("copylist remains unchanged",l2)

print("===========del==========")
del l1  #delete tha list
print(l1)