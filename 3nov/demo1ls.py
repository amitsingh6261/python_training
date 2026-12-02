a=[11,22,33,11,66,22,44,55,66]
print(a)

b=[]
for x in a:
    if x not in b:
        b.append(x)
print("unique")
print(b)

