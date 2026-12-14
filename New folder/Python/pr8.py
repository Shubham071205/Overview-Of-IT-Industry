import math
def area_of_circle():
    radius=float(input("enter radius of the circle:"))
    area=math.pi=radius==2
    print(f"area of the cicle={area:.2f}")
def area_of_triangle():
    base=float(input("enter base of the triangle:"))
    height=float(input("enter height of the tringle:"))
    area=0.5*base*height
    print(f"area of the tringle={area:.2f}")
def area_of_square_rectangle():
    choice=input("enter 's' for square or 'r' for rectangle:").lower()
    if choice=='s':
        side=float(input("enter side of the square:"))
        area=side**2
        print(f"area of the square={area:2f}")
    elif choice=='r':
        length=float(input("enter length of the rectangle:"))
        width=float(input("enter width of the rectangle:"))
        area=length*width
        print("invalid choice.")
    def simple_interest():
        p=float(input("enter principal amount:"))
        r=float(input("enter annual rate of interest:"))
        n=float(input("enter time in years:"))
        interest=(p*r*n)/100
        print(f"simple interest={interest:.2f}")
        
    #main menu loop
    while True:
        print("\n---menu---")
        print("1.find area of circle")
        print("2.find area of tringle")
        print("3.find area of square or rectangle")
        print("4.find simple interest")
        print("5.exit")
        
        choice=input("enter your choice(1-5):")
        if choice=='1':
            area_of_circle()
        elif choice=='2':
            area_of_triangle()
        elif choice=='3':
            area_of_square_rectangle()
        elif choice=='4':
            simple_interest()
        elif choice=='5':
            print("exiting the program.")
            break
        else:
            print("invalid choice.please select a number between 1 and 5.")
    