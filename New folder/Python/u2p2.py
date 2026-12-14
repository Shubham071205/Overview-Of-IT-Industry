import array as arr 
#step 1:create an empty7 integer array
a=arr.array('i',[])

#step 2:take array input from users 
n=int(input("enter the number of elements:"))
print("enter",n,"integer elements:")
for i in range(n):
    a.append(int(input("enter elements:")))
    
print("\n intial array:",a)

#1.append()
val=int(input("\nenter a value to append"))
a.append(val)
print("after append:",a)

# 2.insert()
pos=int(input("\nEnter position to insert at:"))
val=int(input("Enter value to insert at:"))
a.insert(pos,val)
print("After insert:",a)

#3.remove()
val=int(input("\nEnter a value to remove"))
if val in a:
    a.remove(val)
    print("After remove:",a)
else:
    print("value not found in array")

# 4.pop()
if len(a)>0:
    pos=int(input("\nEnter index to pop(0 to {}):".format(len(a)-1)))
    if 0<= pos < len(a):
        popped=a.pop(pos)
        print("popped value:",popped)
        print("After pop:",a)
    else:
        print("Array is empty; cannot pop.")

# 5.index()
val=int(input("\nEnter value to find index of:"))
if val in a:
    idx=a.index(val)
    print("Index of",val,"is:",idx)

else:
    print("value not found.")

# 6.tolist()
lst=a.tolist()
print("\nArray converted to list:",lst)


# 7.count()
val=int(input("\nEnter value to count in array:"))
count=a.count(val)
print("count of",val,"is:",count)



