bigger = lambda a,b:a if a> b else b

num1 =int(input("enter first number: "))
num2 =int(input("enter second number: "))

result = bigger(num1,num2)
print("bigger number is:",result)
