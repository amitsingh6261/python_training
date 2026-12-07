import os
if(os.path.exists("myfile.txt")):
    x=open("myfile.txt","r")
    s=x.read()
    print ("fiule content-",s)
else:
    print("file not found")
 