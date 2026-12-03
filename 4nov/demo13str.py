#change string  immutable to mutable using join.

s="hello"
l1=list(s)
l1[0]="x"
newstr="".join(l1)
print(newstr)

# using replace method
newstr=s.replace("x","h")
print(newstr)