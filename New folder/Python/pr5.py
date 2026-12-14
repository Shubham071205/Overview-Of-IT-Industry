lst=input("enter element first list seprated by space: ").split()
com=[]
noncom=[]

for i in lst:
    if lst.count(i) > 1:
        if i not in com: #avoide duplicate
            com.append(i)
    else: 
        noncom.append(i)
        

print("common element in the list: ",com)
print(" non common element in the list: ",noncom)