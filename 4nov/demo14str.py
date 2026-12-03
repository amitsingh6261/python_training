s="python is easy language"
search=input("enter the search string: ")
x=s.find(search)  # only first occurence of search string will be returned

if (x==0):
    print("search string is present:=",x)
else:
    print("search string is not present:=",x)