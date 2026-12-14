class student:
    def _init_(self,name,r_no,marks):
        self.name=name
        self.r_no=r_no
        self.marks=marks
        
    def display(self):
        print("student details:")
        print(f"name:{self.name}")
        print(f"roll no.:{self.r_no}")
        print(f"marks:{self.marks}")
s1=student("krens",18,"500")

s1.display()