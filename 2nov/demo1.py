# unit conversion prg
import sys
while True:
 print("press 1 for km to meter")
 print("press 2 for meter to km")
 print("press 3 for faherenheit to celsius")
 print("press 4 for celcius to faherenheit")
 print("press 5 for kilogram to gram")
 print("press 6 for gram to kilogram")
 print("press 7 for exit")

 ch=int(input("enter your choice: "))
 if ch==7:
    print("thank you for using this program")
    sys.exit()
 elif ch < 1 or ch > 7:
    print("Invalid choice! ")
    continue
   
 value=float(input("enter the value: "))

 if ch==1:
  
    print("result is ",value*1000,"meter")
 elif ch==2:
    print("result is ",value/1000,"km")  
 elif ch==3:
    print("result is ",(value-32)*5/9,"celsius")
 elif ch==4:
    print("result is ", (value*9/5)+32,"faherenheit")
 elif ch==5:
    print("result is ",value*1000,"gram")
 elif ch==6:
    print("result is ",value/1000,"kilogram")
 else:
    print("invalid choice")

