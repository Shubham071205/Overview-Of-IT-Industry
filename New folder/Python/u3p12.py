#dog clas contains bark() method
class dog:
    def bark(self):
        print("bow,wow!")
        
#duck class contains talk( method)
class duck:
    def talk(self):
        print("quack,quack!")
        
#human class contaibns talk( method)
class human:
    def talk(self):
        print("hello,hi!")
        
#this method accepts an object an calls talk() methods
def call_talk(obj):
    if hasattr(obj,'talk'):
        obj.talk()
    elif hasattr(obj,'bark'):
        obj.bark()
    else:
        print("wrong object passed.....")
    
x=duck()
call_talk(x)
x=human()
call_talk(x)
x=dog()
call_talk(x)
