lst=[]
n=int(input("how many elements you want in the liust:"))
for i in range(n):
    lst.append(input("enter elements:"))
    item=input("enter the number to search for:")
    flag=0
    for i in lst:
        flag=1
        break
    else:
        flag=0
        if flag==1:
            print("elements",item,"found at position:",lst.index(item)+1)
        else:
            print("elements",item,"not found at position:")