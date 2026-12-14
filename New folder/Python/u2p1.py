import array  as arr
a=arr.array('i',[])
n=int(input("enter no of elements to be entered (enter minimum 4 elements):"))

for i in range(n):
    a.append(int(input("enter elements:")))
print("old array is:",a)
    
a[1]=7
print(a)
    
a[0:2]=arr.array('i',[8,9])
print(a)