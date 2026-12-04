product={"code":111,"name":"printer"}
print(type(product))
print(product)
print()

print("===assignment operator===")
product["price"]=22222
print(product)
print()

print("===updation===")
product["code"]=121
print(product)
print()

print("===update(): add new data in key+value formate===")
product.update({"qty":2})
print(product)
print()

print("===keys(): return all keys of dictionary===")
print(product.keys())
print(product.values())
print()

print("===item(): return all key+values of dic===")
print(product.items())

print("===pop(): remove data on the basis of key===")
product.pop("qty")
print(product)
print()

print("===popitem(): remove last record of dic===")
product.popitem()
print(product)
print()

print("===get(): return key on tyhe basis of value===")
x=product.get("code")
print(x)
print()

print("===copy():===")
productnew=product.copy()
print(productnew)
print(product)
productnew["qty"]=11
print(productnew)
print(product)
print()

print("===clear===")
productnew.clear()
print(productnew)
productnew["productcode"]=1221
productnew["name"]="monitor"
productnew["proce"]=32322
print(productnew)
del productnew
#print(productnew)