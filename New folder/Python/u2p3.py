import array as arr 

#step 1.:input from the user
n=int(input("enter the number of elements in the array;"))
a=arr.array('i',[])

print("enter",n,"integer elements:")
for i in range(n):
    a.append(int(input("enter elements:")))
print("\n orignal array:",a)

#step.2:bubble sort algoritham
for i in range(n):
    for j in range(0,n-i -1):
        if a[j]>a[j+1]:
            a[j],a[j+1]=a[j+1],a[j]
            
#step3:output sorted array
print("\nsorted array(ascending order)")
