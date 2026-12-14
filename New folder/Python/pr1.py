#sawap two variables without taking 3rd variable

#get input from the user
num1=int(input("Enter the first number: "))
num2=int(input("Enter the second number: "))

#Display number before swapping
print("Before Swapping")
print("First Number: = ",num1)
print("Second Number: = ",num2)

# swap the number using addition and subtraction
num1=num1+num2
num2=num1-num2
num1=num1-num2

# display numbers after swapping
print("After Swapping")
print("First Number: = ",num1)
print("Second Number: = ",num2)  # Output: 5 3