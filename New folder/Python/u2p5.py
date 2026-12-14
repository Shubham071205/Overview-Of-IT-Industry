def prime_generator(lb,ub):
    for num in range(lb,ub+1):
        if num>1:
            for i in range(2,num):
                if(num % i)==0:
                    break
                else:
                    print(num)
lb=int(input("enter lower range:"))
ub=int(input("enter upper range:"))
prime_generator(lb,ub)