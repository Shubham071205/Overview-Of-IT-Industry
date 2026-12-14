def student_info(name,age,grade="not provided",*args,**kwargs):
    print("name:",name)
    print("age:",age)
    print("gender:",grade)
    print("-----------")
    
    #handaling extra position arguments
    if args:
        print("additional positional info:",args)
    #handaling extra keyword arguments
    if kwargs:
        print("additional keword info:",kwargs)
    print("..............")
    
#step.1:position argument
print("using posing argument:")
student_info("krens",14)
    
#step.2:keyword argument
print("using keyword arguments:")
student_info(age=15,name="bob",grade="9th")
    
#step.3:default arguments (grade will use the default value)
print("using default arguments:")
student_info(name="charlie",age=13)

#step.4:using *args and **kwargs
print("using variable length arguments:")
student_info("devid",16,"10th","basketball team","honor roll",hobby="chess",gpa=3.8)