class number:
    def __init__(self,x,y):
        self.x=x
        self.y=y
        
    def __add__(self,other):
        x=self.x+other.x
        y=self.y+other.y
        return(x,y)

obj=number(2,2)
obj1=number(1,1)
obj2=obj+obj1
print(obj+obj1)