CC=g++

# Will be the options passed to the compiler.
CFLAGS=-c -Wall

OBJECTS = main.o isOdd.o isEven.o
all: prog

prog: $(OBJECTS)
	$(CC) $(OBJECTS) -o prog

%.o: %.cpp
	$(CC) $(CFLAGS) $<

clean:
	rm -rf *.o