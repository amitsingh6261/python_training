from multipledispatch import dispatch  # for function overlaoding

@dispatch(int)
def add(x):
    print(x+x)

@dispatch(int,float)
def add(x,y):
    print(x+y)

add(11)
add(12,12.3)