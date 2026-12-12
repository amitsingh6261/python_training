#function overriding
# same function name base + derived class

class base:
    def display(self):
        print("base class called")
class derived:
    def display(self):
        base.display(self)     # function within function call
        print("derived class called")

o=derived()
o.display()