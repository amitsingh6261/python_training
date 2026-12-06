# keyword argument list function

def product(name,code):
    print("product code-",code)
    print("product name-",name)

product(code=1,name="printer")


def product(**p):
    print(p)
product(code=1,name="dvd",qty=3,price=321)

product(code=2,name="cpu",qty=3,price=3333421)

product(code=3,name="moniter",qty=3,price=333321)