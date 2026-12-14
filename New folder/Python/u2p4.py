import array as arr 

#step.1:create array from user input
a=arr.array('i',[])
n=int(input("enter the number of elements"))

print("enter",n,"integer elements:")
for i in range(n):
    a.append(int(input("enter elements:")))
    
print("\n array:")

#step.2:get the elements to search

search_elements=int(int(input("\n enter the elements to search:")))

#step.3:use index() method to find to position

if search_elements in a:
    position=a.index(search_elements)
    print(f"elemets {search_elements} found atindex {position}.")
    
else:
    print(f"elements{search_elements} not found in the array.")
    