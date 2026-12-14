#step1: Get array size from user
size = int(input("Enter the number of elements in the byte array"))

#step 2: Get byte value from user
byte_value = []
for i in range(size):
    while True:
        val=int(input(f"enter byte value {i+1}(0-255):"))
        if 0<=val<=255:
            byte_value.append(val)
            break
        else:
            print("Invalid byte Enter a value between 0 and 255")
            
# create the bytearaay
b_array = bytearray(byte_value)
print("\n original byte array:",list(b_array))

#step 3: modify an elements
index = int(input("/n Enter the index (0 based) to modify:"))
if 0<=index <size:
    while True:
        new_value = int(input(f"Enter new byte value for index {index}(0-255):"))
        if 0<=new_value<=255:
            b_array[index]=new_value
            break
        else:
            print("Invalid byte Enter a value between 0 and 255")
else:
    print("Invalid index. no changes made")
    
#step 4: print the modified byte array
print("\n modified byte array:",list(b_array))