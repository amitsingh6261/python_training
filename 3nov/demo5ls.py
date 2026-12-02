#slicing

a=[10,20,30,40,50,60,70,8,90,100]
print(a[::]) # all data
print(a[2::]) # print 2 index to all
print(a[-5:-3:]) # print 60 70
print(a[0:10:2]) # 0 to 9 with step 2
print(a[::-1]) # print list in reverse order
print(a[::5]) 

del a[0:4]
print(a)
