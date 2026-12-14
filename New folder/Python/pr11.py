cent=float(input("enter length in cm:-"))
if cent<0:
    print("enter length is valid")
    
else:
    inch=cent/2.54
    print(f"length in inches is{inch:.2f}:")