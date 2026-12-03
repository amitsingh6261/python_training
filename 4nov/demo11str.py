s=input("enter the string: ")
print(s)
word=s.split(" ")
print(word)
# 1 ye bhi ho skta hai
count=0
for i in word:
  for j in i:
   count+=1
print("count of characters:=",count)

# 2 ye bhi ho skta  hai
word=0
charcount=0
for i in s:
    word+=1
    charcount+=len(i)