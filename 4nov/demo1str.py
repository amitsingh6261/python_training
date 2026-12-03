s="abccde123"
print(type(s))
print(s)

# for in with strinrg

for i in s:
    print(i)

    # loop with range
    for i in range(0,len(s)):
        print("index-", i ,"data-",s[i])
