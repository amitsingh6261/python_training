# for create a file

fp=open("myfile.txt","a")

data="""
pyhton is programming language its provide no. of module.
"""
fp.write(data)
print("file created")
fp.close()
print("file status:-",fp.closed )