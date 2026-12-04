s1={11,22,33,44}
s2={11,12,13,15,17}
print(s1)
print(s2)
print("===deff===")
s3=s1.difference(s2)
print(s3)
print("===intersection===")
s3=s1.intersection(s2)
print("===union===")
s3=s1.union(s2)
print(s3)
print("==update===")
s1.update(s2)
print(s1)

del s1
#print(s1)


