class student:
    #class variable (comman to all instance)
    school_name="delhi public school"
    
    def _init_(self,name,rno):
        self.name=name
        self.rno=rno
        
    #instance method
    def display(self):
        print(f"name   :{self.name}")
        print(f"roll no.  :  {self.rno}")
        print(f"school     :  {student.school_name}")
        
#create instance
s1=student("kashis",10)
s2=student("kaml",11)

s1.display()
s2.display()