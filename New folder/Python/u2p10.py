import employee

print("salary program")
b=int(input('enter basic salary:'))
print('your basic salary is',b)

da=employee.DA(b)
print("DA:",da)

hra=employee.HRA(b)
print("HRA",hra)

pf=employee.PF(b)
print("PF:",pf)

itax=employee.ITEX(b)
print("ITAX",itax)

gross_sal=b+da+hra-pf
net_sal=gross_sal-itax

print("your gross salary is:",gross_sal)
print("your net salary is:",net_sal)