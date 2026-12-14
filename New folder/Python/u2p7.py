def displaylist(a):
    print("list is:",a)
    
def createlist(a,j):
    a.append(j)
    
a=[]

n=int(input("enter no of elements to inserted:"))
for i in range(n):
    createlist(a,int(input("enter elemets:")))
    
displaylist(a)