#function overriding
# same function name base + derived class

class base:
    def __init__(self):
        print("base class called")
class derived:
    def __init__(self):
        # super().__init__()    # call base class constructor
        print("derived class called")

o=derived()
o1=base()