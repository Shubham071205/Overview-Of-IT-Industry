class car:
    #class variable
    num_wheels=4
    
    def __init__(self,company,model,color):
        self.company=company
        self.model=model
        self.color=color
    def display_detail(self):
        print(f"this is a {self.color} {self.company} {self.model}.")
        print(f"it has {car.num_wheels}wheels.")
        
car1=car("toyota","carmy","blue")
car2=car("honda","civic","red")

print("car1 detail :")
car1.display_detail()

print("\n car 2 detail :")
car2.display_detail()

car1.color="green"
print("\n car 1 details (after color change)")

car.num_wheels=6
print("\n car 1 details (after changing num_wheels):")

car1.display_detail()

print("\n car 2 details (after changing num_wheels):")
car2.display_detail()