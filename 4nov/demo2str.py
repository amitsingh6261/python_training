# lower to upper case
s="abc"
print(ord(s[0]))  # acii code value

for i in s:
    print(chr(ord(i)-32))

    
    #upeer to lower case

str="ABSD"
for i in str:
  print(chr(ord(i)+32))