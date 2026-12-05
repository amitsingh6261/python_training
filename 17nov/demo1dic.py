
#nested dict
product={
    1:{"code":1,"name":"printer","price":"22222"},
    2:{"code":2,"name":"cpu","price":"223222"},
    3:{"code":3,"name":"moniter","price":"222222"}
}
print(product)

product[1]["code"]=1111
print(product)
product[1]["name"]="printer1"
print(product)
product[1]["price"]="122222"
print(product)