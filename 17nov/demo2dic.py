
# dynamic dict

print(type(product))
n=int(input("Enter number of products:"))
for i in range(1,n+1):
    key=(input("Enter key:"))
    value=(input("Enter value:"))
    product.update({key:value})
print(product)
    