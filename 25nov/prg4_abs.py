from abc import ABC, abstractmethod

class base(ABC):
    @abstractmethod
    def display(self):
        pass
class derived(base):
    def display(self):
        print("display called in derived")
    def demo(self):
        print("demo called")

o=derived()
o.display()
o.demo()