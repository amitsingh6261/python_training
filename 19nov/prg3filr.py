# =for read file

x=open("myfile.txt","r")
#s=x.read(4)
#s=x.read()
# s=x.readline()  # read single top most line
s=x.readlines()  # read data in list formate
print("file content- ",s)